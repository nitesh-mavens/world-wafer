<?php
$baseDir = dirname(dirname(__FILE__));
return [
    'plugins' => [
        'Bake' => $baseDir . '/vendor/cakephp/bake/',
        'CakeExcel' => $baseDir . '/vendor/dakota/cake-excel/',
        'Cewi/Excel' => $baseDir . '/vendor/Cewi/Excel/',
        'DebugKit' => $baseDir . '/vendor/cakephp/debug_kit/',
        'Migrations' => $baseDir . '/vendor/cakephp/migrations/',
        'Production' => $baseDir . '/plugins/Production/',
        'SampleWafer' => $baseDir . '/plugins/SampleWafer/',
        'WyriHaximus/TwigView' => $baseDir . '/vendor/wyrihaximus/twig-view/'
    ]
];