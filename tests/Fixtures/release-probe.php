<?php

declare(strict_types = 1);

use Kirby\Cms\App;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;
use Kirby\Form\Form;

// Installs the runtime files as a manual download would, in a site without the plugin's Composer autoloader.
$root = dirname(__DIR__, 2);
$loader = require $root . '/playground/vendor/autoload.php';
$loader->setPsr4('GrommasDietz\\KirbyLocale\\', []);

if (class_exists(GrommasDietz\KirbyLocale\Locales::class) === true) {
    throw new RuntimeException('Composer already loads the plugin.');
}

$index = sys_get_temp_dir() . '/kirby-locale-release-' . bin2hex(random_bytes(6));
$plugin = $index . '/site/plugins/kirby-locale';

try {
    foreach (['lib', 'resources', 'translations'] as $folder) {
        Dir::copy($root . '/' . $folder, $plugin . '/' . $folder);
    }

    F::copy($root . '/index.php', $plugin . '/index.php');

    $kirby = new App(['roots' => ['index' => $index]]);
    $form = new Form(fields: ['language' => ['type' => 'locale']], model: $kirby->site());

    echo count($form->field('language')->toArray()['options']) . ' options';
} finally {
    Dir::remove($index);
}
