# [4.0.0](https://github.com/grommasdietz/kirby-locale/compare/v3.0.0...v4.0.0) (2026-12-24)

* feat!: show the title locale in Kirby's own dialogs ([13e199b](https://github.com/grommasdietz/kirby-locale/commit/13e199b7321bfeabbf95f9cb7966517541a1aacf))

### BREAKING CHANGES

* add the field `title_locale` with `type: locale` to a
  page blueprint and to its `create.fields`. The option
  `intendedTemplate` and the API routes for the locales are gone. Existing
  content stays valid. See "Upgrade from version 3" in the usage guide.

# [3.0.0](https://github.com/grommasdietz/kirby-locale/compare/v2.1.5...v3.0.0) (2026-11-24)


* feat!: migrate Locale to Kirby 6 ([11e3134](https://github.com/grommasdietz/kirby-locale/commit/11e31343e2f1a17a5075f600b4a8bdea9a744630))
* feat!: prepare Kirby 6 compatibility ([#83](https://github.com/grommasdietz/kirby-locale/issues/83)) ([898fe12](https://github.com/grommasdietz/kirby-locale/commit/898fe12f43299c760546489e90f35bfe8796e0f2))


### Bug Fixes

* **locale:** validate dialog labels and hook types ([250e865](https://github.com/grommasdietz/kirby-locale/commit/250e86572509d93df6e2a9ae7d40ee054f902d43))
* **panel:** finish Kirby 6 create dialog compatibility ([9558231](https://github.com/grommasdietz/kirby-locale/commit/9558231656792913177de63100b02720965de012))


### BREAKING CHANGES

* This preview requires Kirby 6 and PHP 8.3. Kirby 5 remains on main.
* Requires Kirby 6 and PHP 8.3. Uses native dialog controllers and Vue 3.

## [2.1.5](https://github.com/grommasdietz/kirby-locale/compare/v2.1.4...v2.1.5) (2026-11-19)


### Bug Fixes

* **locale:** validate dialog labels and hook types ([4f343ee](https://github.com/grommasdietz/kirby-locale/commit/4f343eeb6e9005a15ed0d5309d00f2b2c295efa4))

## [2.1.4](https://github.com/grommasdietz/kirby-locale/compare/v2.1.3...v2.1.4) (2026-11-02)


### Bug Fixes

* **ci:** retain queued dependency merge jobs ([8343104](https://github.com/grommasdietz/kirby-locale/commit/8343104f2d634e73d182416bfd64aad217e53f4a))

## [2.1.3](https://github.com/grommasdietz/kirby-locale/compare/v2.1.2...v2.1.3) (2026-05-12)


### Bug Fixes

* **ci:** track plugins dir for psalm path resolution ([bbb47e6](https://github.com/grommasdietz/kirby-locale/commit/bbb47e65ba6df67847354e88e8733acec1aa475a))

## [2.1.2](https://github.com/grommasdietz/kirby-locale/compare/v2.1.1...v2.1.2) (2026-05-12)


### Bug Fixes

* **playground:** align site title and home page content ([60d04b2](https://github.com/grommasdietz/kirby-locale/commit/60d04b217c9510e939a4d36afc57bace57d2d891))

## [2.1.1](https://github.com/grommasdietz/kirby-locale/compare/v2.1.0...v2.1.1) (2026-05-12)


### Bug Fixes

* **deps:** update config.platform to 8.3.16 and regenerate composer.lock ([f946b50](https://github.com/grommasdietz/kirby-locale/commit/f946b503daf2369448bc99191f1dc87ac9a60372))

# [2.1.0](https://github.com/grommasdietz/kirby-locale/compare/v2.0.1...v2.1.0) (2026-03-24)


### Features

* **dialog:** add locale field to page create dialog ([34aadb3](https://github.com/grommasdietz/kirby-locale/commit/34aadb3bd7afbccbf5832a78f9a40979d00d6454))

## [2.0.1](https://github.com/grommasdietz/kirby-locale/compare/v2.0.0...v2.0.1) (2026-03-12)


### Bug Fixes

* **readme:** restore Composer package name in install command ([19ec7c6](https://github.com/grommasdietz/kirby-locale/commit/19ec7c627e57e2612579209c73be8117abf72489))

# [2.0.0](https://github.com/grommasdietz/kirby-locale/compare/v1.0.7...v2.0.0) (2026-03-12)


* feat!: rename plugin registry ID to grommasdietz/locale ([cc84e12](https://github.com/grommasdietz/kirby-locale/commit/cc84e12517e78da6daa7ee0ec0d0cd565b124fca))


### Bug Fixes

* **playground:** update option key to grommasdietz.locale.intendedTemplate ([6dae93c](https://github.com/grommasdietz/kirby-locale/commit/6dae93c31880647d75fa71e05376949447c1806f))


### BREAKING CHANGES

* The plugin's Kirby ID changes from
`grommasdietz/kirby-locale` to `grommasdietz/locale`. All option keys
change from `grommasdietz.kirby-locale.*` to `grommasdietz.locale.*`
(e.g. `grommasdietz.locale.locales`, `grommasdietz.locale.catalog`,
`grommasdietz.locale.intendedTemplate`). All Panel API routes change
from `grommasdietz/kirby-locale/*` to `grommasdietz/locale/*`. Update
your site config and any custom API consumers accordingly.

# Changelog

All notable changes to this project will be documented in this file.

## [2.0.0] — 2026-03-12

### BREAKING CHANGES

- The plugin's registry ID has changed from `grommasdietz/kirby-locale` to `grommasdietz/locale` to align with the getkirby.com plugin directory convention (no `kirby-` prefix in the registry name). The Composer package name (`grommasdietz/kirby-locale`) is unchanged.
- All Kirby option keys have changed accordingly: `grommasdietz.kirby-locale.*` → `grommasdietz.locale.*`. Update your site config wherever you set options such as `grommasdietz.locale.locales`, `grommasdietz.locale.catalog`, or `grommasdietz.locale.intendedTemplate`.
- All Panel API routes have changed: `grommasdietz/kirby-locale/*` → `grommasdietz/locale/*`.
