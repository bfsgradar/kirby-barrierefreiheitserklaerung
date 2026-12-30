<?php

use Kirby\Cms\App;

App::plugin('bfsgradar/barrierefreiheitserklaerung', [
    'options' => [
        // Nur für einsprachige Websites, sonst gilt die Sprache der Seite.
        'sprache' => 'de',
    ],
    'blueprints' => [
        'blocks/bfsg-erklaerung' => __DIR__ . '/blueprints/blocks/bfsg-erklaerung.yml',
    ],
    'snippets' => [
        'blocks/bfsg-erklaerung' => __DIR__ . '/snippets/blocks/bfsg-erklaerung.php',
    ],
]);
