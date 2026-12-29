<?php

declare(strict_types = 1);

namespace GrommasDietz\KirbyLocale\Tests\Integration;

use GrommasDietz\KirbyLocale\Locales;
use GrommasDietz\KirbyLocale\Tests\TestCase;
use Kirby\Toolkit\I18n;

final class LocalesTest extends TestCase
{
    protected function tearDown(): void
    {
        I18n::$locale = 'en';

        parent::tearDown();
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, array<string, mixed>> Options by their value
     */
    private function options(array $options = [], string $current = '', string $panel = 'en'): array
    {
        $kirby = $this->bootKirby(['options' => $options]);
        I18n::$locale = $panel;

        return array_column(Locales::options($kirby, $current), null, 'value');
    }

    public function testListsTheLanguagesOfTheSiteFirst(): void
    {
        $options = $this->options();

        self::assertCount(183, $options);
        self::assertSame(['de', 'en'], array_slice(array_keys($options), 0, 2));
        self::assertSame('Site languages', $options['de']['group']);
        self::assertSame('Other languages', $options['fr']['group']);
        self::assertSame('French (fr)', $options['fr']['text']);
    }

    public function testNamesAndSortsTheCatalogInTheLanguageOfThePanel(): void
    {
        $options = $this->options(panel: 'de');
        $others  = array_keys(array_filter($options, static fn (array $option): bool => $option['group'] === 'Weitere Sprachen'));

        self::assertSame('Französisch (fr)', $options['fr']['text']);
        self::assertSame('Englisch (en)', $options['en']['text']);
        // Ägyptisch would come last by its bytes, as „Afar“ comes before „Abchasisch“ by its code
        self::assertSame(['ab', 'aa', 'af'], array_slice($others, 0, 3));
    }

    public function testConfiguredLocalesReplaceTheOnesOfTheCatalog(): void
    {
        $options = $this->options([
            'grommasdietz.locale.locales' => [
                ['code' => 'en-GB', 'name' => ['en' => 'British English', 'de' => 'Britisches Englisch']],
                ['code' => 'fr', 'name' => 'Français', 'group' => 'Team'],
                'de-AT',
                ['name' => 'without a code'],
                null,
            ],
        ], panel: 'de');

        self::assertSame('Britisches Englisch (en-GB)', $options['en-GB']['text']);
        self::assertSame('Weitere Sprachen', $options['en-GB']['group']);
        self::assertSame('Français (fr)', $options['fr']['text']);
        self::assertSame('Team', $options['fr']['group']);
        self::assertStringContainsString('sterreich', $options['de-AT']['text']);
        self::assertCount(185, $options);
    }

    public function testTheCatalogCanBeTurnedOffOrReplaced(): void
    {
        self::assertSame(['de', 'en'], array_keys($this->options(['grommasdietz.locale.catalog' => false])));
        self::assertSame(['de', 'en', 'ja'], array_keys($this->options([
            'grommasdietz.locale.catalog' => fn (): array => [['code' => 'ja', 'name' => 'Japanese']],
        ])));
    }

    public function testKeepsASavedLocaleWithoutAnOption(): void
    {
        $options = $this->options(current: 'pt-BR');

        self::assertSame('pt-BR', array_key_first($options));
        self::assertArrayNotHasKey('group', $options['pt-BR']);
        self::assertArrayNotHasKey('"><script>', $this->options(current: '"><script>'));
        self::assertCount(183, $this->options(current: 'DE'));
    }
}
