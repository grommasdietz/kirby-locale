<?php

use GrommasDietz\KirbyLocale\Dialog\LocaleDialogController;
use GrommasDietz\KirbyLocale\Dialog\PageChangeTitleDialogController;
use GrommasDietz\KirbyLocale\Field\LocaleField;
use Kirby\Cms\App;
use Kirby\Panel\Controller\Dialog\PageCreateDialogController;
use Kirby\Sane\Html;

// A Composer installation, also a local path install or the playground, already autoloads the plugin and
// its dependencies. Only a manual installation loads the plugin's own vendor folder, so the development
// packages of a checkout never replace the site's.
if (!class_exists(\GrommasDietz\KirbyLocale\Locales::class)) {
    $autoload = __DIR__ . '/vendor/autoload.php';

    if (is_file($autoload)) {
        require_once $autoload;
    } else {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'GrommasDietz\\KirbyLocale\\';

            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . '/lib/' . str_replace('\\', '/', $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}

// keeps the marks of the Writer when Kirby cleans up the HTML
$attributes = Html::$allowedTags['span'] ?? [];
Html::$allowedTags['span'] = array_values(array_unique([
    ...(is_array($attributes) ? $attributes : []),
    'class',
    'lang',
    'translate',
]));

// lets `create.fields` of a page blueprint use the field
if (in_array('locale', PageCreateDialogController::$fieldTypes, true) === false) {
    PageCreateDialogController::$fieldTypes[] = 'locale';
}

App::plugin('grommasdietz/locale', [
    'areas' => [
        'locale' => fn (): array => [
            'menu'    => false,
            'dialogs' => [
                'locale' => [
                    'action' => LocaleDialogController::class,
                ],
            ],
        ],
        'site' => [
            'dialogs' => [
                'page.changeTitle' => [
                    'pattern' => 'pages/(:any)/changeTitle',
                    'action'  => PageChangeTitleDialogController::class,
                ],
            ],
        ],
    ],
    'fields' => [
        'locale' => LocaleField::class,
    ],
    'translations' => [
        'cs' => require __DIR__ . '/translations/cs.php',
        'da' => require __DIR__ . '/translations/da.php',
        'de' => require __DIR__ . '/translations/de.php',
        'en' => require __DIR__ . '/translations/en.php',
        'es' => require __DIR__ . '/translations/es.php',
        'fr' => require __DIR__ . '/translations/fr.php',
        'nb' => require __DIR__ . '/translations/nb.php',
        'nl' => require __DIR__ . '/translations/nl.php',
        'pl' => require __DIR__ . '/translations/pl.php',
        'sv' => require __DIR__ . '/translations/sv.php',
    ],
]);
