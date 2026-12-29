<?php

declare(strict_types = 1);

namespace GrommasDietz\KirbyLocale\Tests\Integration;

use GrommasDietz\KirbyLocale\Field\LocaleField;
use GrommasDietz\KirbyLocale\Tests\TestCase;
use Kirby\Form\Field;
use Kirby\Form\Form;
use PHPUnit\Framework\Attributes\DataProvider;

final class LocaleFieldTest extends TestCase
{
    /** @param array<string, mixed> $props */
    private function field(array $props = [], string $value = ''): LocaleField
    {
        $form = new Form(
            fields: ['language' => ['type' => 'locale', ...$props]],
            model: $this->kirby->page('home'),
        );
        $field = $form->fill(input: ['language' => $value])->field('language');

        self::assertInstanceOf(LocaleField::class, $field);

        return $field;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->bootKirby()->impersonate('kirby');
    }

    public function testComesWithItsOwnLabelIconAndOptions(): void
    {
        $props = $this->field()->toArray();

        self::assertSame('locale', $props['type']);
        self::assertSame('Locale', $props['label']);
        self::assertSame('translate', $props['icon']);
        self::assertSame('No locale', $props['placeholder']);
        self::assertFalse($props['hidden']);
        self::assertCount(183, $props['options']);
    }

    public function testTheBlueprintCanChangeTheTextsAndOptions(): void
    {
        $props = $this->field(['label' => 'Original', 'options' => ['la' => 'Latin']])->toArray();

        self::assertSame('Original', $props['label']);
        self::assertSame(['la'], array_column($props['options'], 'value'));
    }

    /** @return list<array{string, bool}> */
    public static function values(): array
    {
        return [['', true], ['de', true], ['pt-BR', true], ['<b>', false], ['not a locale', false]];
    }

    #[DataProvider('values')]
    public function testAcceptsLocalesOnly(string $value, bool $isValid): void
    {
        self::assertSame($isValid, $this->field(value: $value)->errors() === []);
    }

    /** Other plugins replace the lists and Kirby keeps only one class for each type. */
    public function testLeavesTheFieldsOfKirbyAlone(): void
    {
        foreach (Field::$types as $type => $class) {
            if ($type !== 'locale' && is_string($class) === true) {
                self::assertStringStartsNotWith('GrommasDietz\\', $class);
            }
        }
    }
}
