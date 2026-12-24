# Architecture

The plugin adds one list of locales, one field and one Writer mark. Everything else is Kirby's own.

## Locales

`Locales::options()` collects the locales of the config, the site and `resources/iso-639-1.php`. PHP's `intl` extension names and sorts them. The field and the dialog of the Writer mark both use this list, so the Panel holds none of its own.

## Field

`LocaleField` extends Kirby's select field and only replaces its options. In the Panel, `k-locale-input` extends `k-select-input` with a heading for each group. The global select stays untouched.

The plugin adds `locale` to `PageCreateDialogController::$fieldTypes`, so Kirby accepts the field in `create.fields`. Kirby shows, validates and saves it like any other field, in the dialogs of all lists of pages.

It doesn't replace the field `pagelist`. Kirby keeps one class for each field type, so plugins that replace it would remove each other's features.

## Title dialog

Kirby has no option to add fields to the dialog that changes a title. The plugin replaces `page.changeTitle` with a controller that extends Kirby's and adds the field `title_locale`, if the blueprint has it with the type `locale`. Unsaved changes of the page take the new locale as well, as Kirby does with the title.

## Writer mark

The mark opens the Panel dialog `locale` and writes the result to the selection. The plugin allows `class`, `lang` and `translate` on `<span>` in Kirby's HTML sanitizer, so the mark survives saving.

---

Next: Continue with [Contributions](../contributions/index.md)
