# Kirby Locale

Mark text in another language in [Kirby CMS](https://getkirby.com). The plugin adds a Writer mark for single words and phrases, and a field for the language of a page title.

![Cover image showing an example of the plugin in use](/.github/assets/hero-image.png)

## Requirements

- Kirby 6
- PHP 8.3+

For Kirby 5, use version 2.x.

## Installation

```bash
composer require grommasdietz/kirby-locale
```

> [!TIP]
> For a manual install, download the **Source code (zip)** archive of a GitHub release and copy it to `site/plugins/kirby-locale`.

## Quickstart

### Writer mark

Enable the locale mark on any Writer field by adding it to the field’s `marks` list:

```yaml
fields:
  text:
    type: writer
    marks:
      - locale
```

The Writer displays the locale mark in the toolbar and highlights tagged segments. Selections get wrapped in `<span lang="…">`.

### Title locales

Add a field `title_locale` to a page blueprint. Editors then choose the locale together with the title, also for new pages:

```yaml
create:
  fields:
    - title_locale

fields:
  title_locale:
    type: locale
    hidden: true
```

Use it in a template:

```php
<h1 lang="<?= $page->title_locale()->esc('attr') ?>"><?= $page->title()->esc() ?></h1>
```

See [usage](docs/usage/index.md) for the options of the field, your own locales and the upgrade from version 3.

### Documentation

Full reference for [usage](docs/usage/index.md), [contributions](docs/contributions/index.md) and [maintenance](docs/maintenance/index.md) lives in [documentation](docs/index.md).

---

## Project information

- [Changelog](CHANGELOG.md)
- [Security policy and reporting](SECURITY.md)
- [Contributing](CONTRIBUTING.md)

---

## License

[MIT](LICENSE.md) © 2025 Grommas Dietz
