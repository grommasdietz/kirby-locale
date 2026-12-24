# Usage

Kirby Locale marks text in another language, so browsers, screen readers and search engines read it correctly.

## Writer mark

Add `locale` to the `marks` of a Writer field:

```yml
# site/blueprints/pages/default.yml
fields:
  text:
    type: writer
    marks:
      - bold
      - italic
      - locale
```

The button opens a list of locales. The selection is saved as `<span class="notranslate" lang="fr" translate="no">`, which also keeps translation tools away from it. Choose the empty option to remove the mark.

## Locale field

The field `locale` is a select field with the languages of the site and of ISO 639-1. It works anywhere in a blueprint:

```yml
fields:
  original_language:
    type: locale
    label: Original language
```

It takes the options of Kirby's [select field](https://getkirby.com/docs/reference/panel/fields/select). Its own `options` replace the list. One more option belongs to this field:

| Option   | Default | Description                                                 |
| -------- | ------- | ----------------------------------------------------------- |
| `hidden` | `false` | Keeps the field out of the form, but not out of the dialogs |

### Title locale

A field with the name `title_locale` belongs to the title of the page. The dialog that changes the title and slug shows it as well. To ask for it when a page is created, list it in Kirby's [`create.fields`](https://getkirby.com/docs/reference/panel/blueprints/page#create):

```yml
# site/blueprints/pages/project.yml
create:
  fields:
    - title_locale

fields:
  title_locale:
    type: locale
    hidden: true
    translate: false # optional, one locale for all languages
```

Read it in a template with `$page->title_locale()`.

Editors who may not update the page see the field, but can't change it.

## Locales

The Writer mark and the field share one list. It has each code once, in this order:

1. The locales of your config
2. The languages of the site
3. The ISO 639-1 catalog

Names appear in the language of the Panel. This needs the PHP extension `intl`. Without it, they are in English.

Add your own locales, or change the name of one, in `site/config/config.php`:

```php
return [
    'grommasdietz.locale.locales' => [
        ['code' => 'en-GB', 'name' => 'British English'],
        ['code' => 'de-CH', 'name' => ['en' => 'Swiss German', 'de' => 'Schweizerdeutsch'], 'group' => 'Dialects'],
    ],
];
```

Only `code` is required. The option can also be a closure that returns the list.

Set `grommasdietz.locale.catalog` to `false` to leave out ISO 639-1, or to a list of your own.

## Upgrade from version 3

Version 4 uses Kirby's own dialog for new pages. The blueprint alone now decides where the title locale appears, and saved content stays as it is.

1. Remove `grommasdietz.locale.intendedTemplate` from the config.
2. In the blueprint of each of these templates, change the field `title_locale` from `type: hidden` to `type: locale` with `hidden: true`, or add it.
3. Add `title_locale` to `create.fields` of these blueprints.

The API routes `grommasdietz/locale/locales`, `options` and `title-locale` are gone. Use the field `locale` in your own forms. In PHP, `GrommasDietz\KirbyLocale\Locales::options($kirby)` returns the list.

---

Next: Continue with [Architecture](./architecture.md)
