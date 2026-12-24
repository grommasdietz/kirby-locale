import { test, expect } from "@playwright/test";

const PANEL_EMAIL = process.env.KIRBY_USER_EMAIL ?? "admin@kirby-locale.test";
const PANEL_PASSWORD = process.env.KIRBY_USER_PASSWORD ?? "playwright";

async function loginToPanel(page) {
  await page.goto("/panel/login");
  await page.getByLabel("Email").fill(PANEL_EMAIL);
  await page.getByLabel("Password").fill(PANEL_PASSWORD);
  await page.getByRole("button", { name: "Log in" }).click();
  await page.waitForURL(/\/panel/);
}

const groupsOf = (select) =>
  select
    .locator("optgroup")
    .evaluateAll((nodes) => nodes.map((node) => node.getAttribute("label")));

async function openRenameDialog(page, modelId) {
  await page.goto(`/panel/pages/${modelId}`);
  await page.waitForLoadState("networkidle");
  await page.getByRole("button", { name: "Settings" }).click();
  await page.getByRole("button", { name: "Rename" }).click();
}

test.describe("Panel integration", () => {
  test("admin can log into the Panel", async ({ page }) => {
    await loginToPanel(page);
    await expect(page).toHaveURL(/\/panel/);
    await expect(page.getByRole("heading", { level: 1 }).first()).toBeVisible();
  });

  test("writer locale mark tags the selected text", async ({ page }) => {
    await loginToPanel(page);
    await page.goto("/panel/pages/home");
    await page.waitForLoadState("networkidle");

    const editor = page.locator(".ProseMirror").first();
    const marked = editor.locator("span.notranslate[lang]");
    await editor.locator("p").first().click({ position: { x: 5, y: 5 } });
    await page.keyboard.press("ControlOrMeta+A");
    await page.getByRole("button", { name: "Locale", exact: true }).click();

    const select = page.locator('.k-dialog select[name="locale"]');
    await expect(select).toBeVisible();
    expect(await groupsOf(select)).toEqual(["Site languages", "Other languages"]);
    expect(await select.locator("option").count()).toBeGreaterThan(50);

    await select.selectOption("fr");
    await page.locator(".k-dialog").getByRole("button", { name: "Ok", exact: true }).click();
    await expect(marked).toHaveCount(1);
    await expect(marked).toHaveAttribute("lang", "fr");
    await expect(marked).toHaveAttribute("translate", "no");

    // the dialog starts with the saved locale and removes the mark without one
    await page.keyboard.press("ControlOrMeta+A");
    await page.getByRole("button", { name: "Locale", exact: true }).click();
    await expect(select).toHaveValue("fr");
    await select.selectOption("");
    await page.locator(".k-dialog").getByRole("button", { name: "Ok", exact: true }).click();
    await expect(marked).toHaveCount(0);
  });

  test("rename dialog shows the locale of blueprints with the field", async ({
    page,
  }) => {
    await loginToPanel(page);

    await openRenameDialog(page, "sample-article");
    const select = page.locator('.k-dialog select[name="title_locale"]');
    await expect(select).toHaveValue("en");
    expect(await groupsOf(select)).toEqual(["Site languages", "Other languages"]);

    await select.selectOption("la");
    await page.locator(".k-dialog").getByRole("button", { name: "Change" }).click();
    await expect(page.locator(".k-dialog")).toHaveCount(0);
    // `hidden: true` keeps the field out of the form
    await expect(page.locator('select[name="title_locale"]')).toHaveCount(0);

    await openRenameDialog(page, "sample-article");
    await expect(select).toHaveValue("la");
    await select.selectOption("en");
    await page.locator(".k-dialog").getByRole("button", { name: "Change" }).click();
    await expect(page.locator(".k-dialog")).toHaveCount(0);

    await openRenameDialog(page, "sandbox");
    await expect(page.locator('.k-dialog input[name="title"]')).toBeVisible();
    await expect(select).toHaveCount(0);
  });

  test("form shows the field as a select", async ({ page }) => {
    await loginToPanel(page);
    await page.goto("/panel/pages/home");
    await expect(page.locator('.k-locale-field select[name="title_locale"]')).toBeVisible();
  });

  test("create dialog of Kirby shows the field", async ({ page }) => {
    await loginToPanel(page);
    await page.goto("/panel");
    await page.waitForLoadState("networkidle");

    const createResponse = page.waitForResponse((response) =>
      response.url().includes("/fields/pages/create") &&
      response.request().method() === "GET"
    );
    await page.getByRole("button", { name: "Add" }).first().click();
    expect((await createResponse).status()).toBe(200);

    // article is the first template of the playground
    await expect(page.locator('.k-dialog input[name="title"]')).toBeVisible();
    await expect(page.locator('.k-dialog select[name="title_locale"]')).toBeVisible();
  });
});
