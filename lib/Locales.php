<?php

namespace GrommasDietz\KirbyLocale;

use Closure;
use Collator;
use Kirby\Cms\App;
use Kirby\Toolkit\I18n;
use Locale;

/**
 * The locales that editors choose from, each code once: the ones of the
 * config first, then the languages of the site and the ISO 639-1 catalog
 *
 * @psalm-type Definition = array{code: string, name: string|null, group: string|null, isSite: bool}
 * @psalm-type Option = array{value: string, text: string, disabled: bool, group?: string}
 */
final class Locales
{
    /**
     * Options of a select, with the languages of the site in the first group
     *
     * @param string $current Stays in the list if it is a valid locale without an option
     * @return list<Option>
     */
    public static function options(App $kirby, string $current = ''): array
    {
        $current = trim($current);
        $locales = self::all($kirby);
        $options = ['current' => [], 'site' => [], 'other' => []];

        if (
            isset($locales[strtolower($current)]) === false &&
            preg_match('/^[a-z]{2,8}([-_][a-z0-9]{1,8})*$/i', $current) === 1
        ) {
            $options['current'][] = self::option($current, self::name($current));
        }

        foreach ($locales as $locale) {
            $key   = $locale['isSite'] === true ? 'site' : 'other';
            $group = $locale['isSite'] === true ? null : $locale['group'];

            $options[$key][] = [
                ...self::option($locale['code'], $locale['name'] ?? self::name($locale['code'])),
                'group' => $group ?? I18n::translate('grommasdietz.locale.dialog.group.' . $key, $key),
            ];
        }

        return array_merge(...array_values($options));
    }

    /**
     * @return array<string, Definition> Keyed by the lowercase code
     */
    private static function all(App $kirby): array
    {
        $catalog = self::catalog();
        $entries = self::entries($kirby, 'locales', []);
        $site    = [];

        foreach ($kirby->languages() as $language) {
            $code      = $language->code();
            $entries[] = ['code' => $code, 'name' => $language->name()];

            // a site in `de-at` also lists `de` as one of its languages
            $site[] = strtolower($code);
            $site[] = strtolower(explode('-', str_replace('_', '-', $code))[0]);
        }

        $entries = [...$entries, ...self::entries($kirby, 'catalog', self::sorted($catalog))];
        $locales = [];

        foreach ($entries as $entry) {
            $entry = is_array($entry) === true ? $entry : ['code' => $entry];
            $code  = is_string($entry['code'] ?? null) === true ? trim($entry['code']) : '';
            $key   = strtolower($code);

            if ($code === '' || isset($locales[$key]) === true) {
                continue;
            }

            $name = self::text($entry['name'] ?? null);

            $locales[$key] = [
                'code'   => $code,
                // the plain English name follows the language of the Panel
                'name'   => $name === ($catalog[$key] ?? null) ? null : $name,
                'group'  => self::text($entry['group'] ?? null),
                'isSite' => in_array($key, $site, true),
            ];
        }

        return $locales;
    }

    /**
     * English names of the languages in ISO 639-1
     *
     * @return array<string, string>
     */
    private static function catalog(): array
    {
        /** @var array<string, string> */
        return require dirname(__DIR__) . '/resources/iso-639-1.php';
    }

    /**
     * Entries of an option, which can be a closure. The catalog
     * is on by default and can be turned off with `false`.
     *
     * @param list<mixed> $default
     * @return list<mixed>
     */
    private static function entries(App $kirby, string $option, array $default): array
    {
        $entries = $kirby->option('grommasdietz.locale.' . $option);

        if ($entries instanceof Closure) {
            $entries = $entries($kirby);
        }

        return match (true) {
            is_array($entries) => array_values($entries),
            $entries === false => [],
            default            => $default,
        };
    }

    /**
     * Name in the language of the Panel. Without the PHP
     * extension `intl`, it is the English one.
     */
    private static function name(string $code): string
    {
        $name = class_exists(Locale::class) === true ? Locale::getDisplayName($code, I18n::locale()) : false;

        return is_string($name) === true && $name !== '' ? $name : self::catalog()[strtolower($code)] ?? $code;
    }

    /**
     * @return array{value: string, text: string, disabled: bool}
     */
    private static function option(string $code, string $name): array
    {
        return [
            'value'    => $code,
            'text'     => $name === $code ? $code : $name . ' (' . $code . ')',
            'disabled' => false,
        ];
    }

    /**
     * The catalog in the order of its names in the language of the Panel
     *
     * @param array<string, string> $catalog
     * @return list<string>
     */
    private static function sorted(array $catalog): array
    {
        $codes = array_map(strval(...), array_keys($catalog));
        $names = array_map(self::name(...), $codes);

        if (class_exists(Collator::class) === true) {
            (new Collator(I18n::locale()))->asort($names);
        } else {
            asort($names, SORT_FLAG_CASE | SORT_STRING);
        }

        return array_map(static fn (int $key): string => $codes[$key], array_keys($names));
    }

    /**
     * A name or group of the config, also with one text per language
     */
    private static function text(mixed $text): string|null
    {
        if (is_array($text) === true) {
            $text = I18n::translate($text);
        }

        return is_string($text) === true && trim($text) !== '' ? trim($text) : null;
    }
}
