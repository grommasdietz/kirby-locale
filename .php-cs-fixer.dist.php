<?php

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    ->name('*.php')
    ->exclude([
        'vendor',
        'kirby',
        'node_modules',
        '.phpunit.cache',
        '.husky',
        '.github',
        'playground/vendor',
        'playground/kirby',
        'playground/site/plugins',
        'playground/site/cache',
        'playground/site/accounts',
        'playground/site/logs',
        'playground/site/sessions',
        'playground/media',
        'playground/site/templates',
        'playground/site/config',
        'playground/content',
        'resources',
    ]);

// The rules of Kirby, but with 4 spaces and methods in the order that is easiest to read
$config = Kirby\PhpCs\Config::create(risky: false);

return $config
    ->setRules([...$config->getRules(), 'ordered_class_elements' => false])
    ->setIndent('    ')
    ->setCacheFile(__DIR__ . '/vendor/.php-cs-fixer.cache')
    ->setFinder($finder);
