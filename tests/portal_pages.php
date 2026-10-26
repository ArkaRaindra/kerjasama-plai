<?php

/** Print public pages that should respond with HTTP 200 without a session. */
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Content\Navigation;

$paths = ['/', '/helpdesk/status'];
$sections = Navigation::sections();
foreach ($sections as $section) {
    $paths[] = '/'.$section['key'];
    foreach ($section['children'] as $child) {
        if (! Navigation::isExternal($child)) {
            $paths[] = '/'.$section['key'].'/'.$child['slug'];
        }
    }
}
echo implode(PHP_EOL, array_unique($paths)).PHP_EOL;
