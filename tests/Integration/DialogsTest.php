<?php

declare(strict_types = 1);

namespace GrommasDietz\KirbyLocale\Tests\Integration;

use GrommasDietz\KirbyLocale\Dialog\LocaleDialogController;
use GrommasDietz\KirbyLocale\Dialog\PageChangeTitleDialogController;
use GrommasDietz\KirbyLocale\Tests\TestCase;
use Kirby\Cms\Page;
use Kirby\Exception\FormValidationException;
use Kirby\Filesystem\Dir;
use Kirby\Panel\Controller\Dialog\PageCreateDialogController;

/**
 * Runs the dialogs on a copy of the playground's content
 */
final class DialogsTest extends TestCase
{
    private string $content;

    protected function setUp(): void
    {
        parent::setUp();

        $this->content = sys_get_temp_dir() . '/kirby-locale-' . bin2hex(random_bytes(6));
        Dir::copy(dirname(__DIR__, 2) . '/playground/content', $this->content);
        $this->request();
    }

    protected function tearDown(): void
    {
        Dir::remove($this->content);

        parent::tearDown();
    }

    /**
     * A fresh app for each request, as in the Panel
     *
     * @param array<string, mixed> $body
     * @param array<string, mixed> $props
     */
    private function request(array $body = [], string $language = 'en', array $props = []): void
    {
        $this->bootKirby([
            'roots'   => ['content' => $this->content],
            'path'    => 'panel/dialogs/pages/home/changeTitle',
            'request' => ['method' => 'POST', 'body' => $body],
            ...$props,
        ]);
        $this->kirby->impersonate('kirby');
        $this->kirby->setCurrentLanguage($language);
    }

    private function page(string $id): Page
    {
        $page = $this->kirby->page($id);
        self::assertInstanceOf(Page::class, $page);

        return $page;
    }

    private function saved(string $id, string $language): string|null
    {
        return $this->page($id)->content($language)->get('title_locale')->value();
    }

    public function testTheTitleDialogShowsTheFieldOfTheBlueprint(): void
    {
        $props = (new PageChangeTitleDialogController($this->page('sample-article')))->load()->props();

        self::assertSame(['title', 'slug', 'title_locale'], array_keys($props['fields']));
        self::assertSame('Locale', $props['fields']['title_locale']['label']);
        // kept out of the form with `hidden: true`
        self::assertFalse($props['fields']['title_locale']['hidden']);
        self::assertSame('en', $props['value']->title_locale);

        $props = (new PageChangeTitleDialogController($this->page('sandbox')))->load()->props();

        self::assertSame(['title', 'slug'], array_keys($props['fields']));
    }

    public function testSavesTheLocaleWithoutANewTitle(): void
    {
        $this->request(['title' => 'Sample Article', 'slug' => 'sample-article', 'title_locale' => 'fr']);
        (new PageChangeTitleDialogController($this->page('sample-article')))->submit();

        self::assertSame('fr', $this->saved('sample-article', 'en'));
        self::assertSame('de', $this->saved('sample-article', 'de'));
        self::assertSame('Sample Article', $this->page('sample-article')->title()->value());
    }

    public function testSavesTheLocaleWithANewTitleAndSlug(): void
    {
        $this->request(['title' => 'Renamed', 'slug' => 'renamed', 'title_locale' => '']);
        (new PageChangeTitleDialogController($this->page('sample-article')))->submit();

        self::assertSame('', (string)$this->saved('renamed', 'en'));
        self::assertSame('Renamed', $this->page('renamed')->title()->value());
    }

    public function testSavesOneLocaleForAllLanguagesWithoutTranslations(): void
    {
        $this->request(['title' => 'Startseite', 'slug' => 'home', 'title_locale' => 'es'], 'de');
        (new PageChangeTitleDialogController($this->page('home')))->submit();

        self::assertSame('es', $this->saved('home', 'en'));
    }

    /** Publishing older changes would bring back the previous locale. */
    public function testUnsavedChangesTakeTheNewLocale(): void
    {
        $this->page('sample-article')->version('changes')->save([
            ...$this->page('sample-article')->content('en')->toArray(),
            'text' => 'Unsaved',
        ], 'en');

        $this->request(['title' => 'Sample Article', 'slug' => 'sample-article', 'title_locale' => 'la']);
        (new PageChangeTitleDialogController($this->page('sample-article')))->submit();

        $changes = $this->page('sample-article')->version('changes')->read('en') ?? [];

        self::assertSame('la', $changes['title_locale'] ?? null);
        self::assertSame('Unsaved', $changes['text'] ?? null);
    }

    public function testAnInvalidLocaleChangesNothing(): void
    {
        $this->request(['title' => 'Renamed', 'slug' => 'renamed', 'title_locale' => '<b>']);

        try {
            (new PageChangeTitleDialogController($this->page('sample-article')))->submit();
            self::fail('The locale was accepted.');
        } catch (FormValidationException) {
            self::assertSame('Sample Article', $this->page('sample-article')->title()->value());
            self::assertSame('en', $this->saved('sample-article', 'en'));
        }
    }

    public function testKirbysOwnDialogCreatesAPageWithTheLocale(): void
    {
        $input = ['title' => 'New', 'slug' => 'new', 'template' => 'article', 'title_locale' => 'ja'];

        $this->request($input);
        $props = (new PageCreateDialogController(blueprints: ['article']))->load()->props();

        self::assertArrayHasKey('title_locale', $props['fields']);
        self::assertFalse($props['fields']['title_locale']['hidden']);

        $this->request($input);
        (new PageCreateDialogController(blueprints: ['article']))->submit();

        $page = $this->kirby->site()->childrenAndDrafts()->find('new');
        self::assertSame('ja', $page?->content('en')->get('title_locale')->value());
    }

    public function testTheWriterAsksForTheLocaleOfASelection(): void
    {
        $this->request(['locale' => 'de']);
        $props = (new LocaleDialogController())->load()->props();

        self::assertSame('locale', $props['fields']['locale']['type']);
        self::assertSame('de', $props['value']->locale);
        self::assertSame('Choose locale for selection', $props['fields']['locale']['label']);
    }
}
