<?php

/**
 * Structural check for Blade views.
 *
 * Blade compiles comments with a non-greedy regex that pairs each `{{--` with
 * the next `--}}`. A comment closed with `-->` instead of `--}}` leaves the
 * opener unmatched, so the regex spans from it to the *following* comment's
 * closer and deletes every template in between. That produces a page that
 * compiles without error but silently renders nothing.
 *
 * Usage: php tests/blade_lint.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$views = [];
$directory = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(__DIR__ . '/../resources/views')
);

foreach ($directory as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $views[] = $file->getPathname();
    }
}

sort($views);

$compiler = app('blade.compiler');
$failures = 0;

foreach ($views as $view) {
    $source = file_get_contents($view);
    $relative = str_replace(dirname(__DIR__, 2) . '/', '', $view);

    $openers = substr_count($source, '{{--');
    $closers = substr_count($source, '--}}');

    if ($openers !== $closers) {
        printf("  - %s: %d comment opener(s) but %d closer(s)%s", $relative, $openers, $closers, PHP_EOL);
        $failures++;
    }

    // A stray `-->` on its own line is almost always a mistyped comment closer.
    foreach (explode("\n", $source) as $number => $line) {
        if (preg_match('/^\s*-->\s*$/', $line)) {
            printf("  - %s:%d: found --> on its own line, expected --}}%s", $relative, $number + 1, PHP_EOL);
            $failures++;
        }
    }

    $compiled = $compiler->compileString($source);
    $temporary = tempnam(sys_get_temp_dir(), 'blade') . '.php';
    file_put_contents($temporary, $compiled);
    exec('php -l ' . escapeshellarg($temporary) . ' 2>&1', $output, $status);
    unlink($temporary);

    if ($status !== 0) {
        printf("  - %s: compiled PHP is invalid: %s%s", $relative, trim($output[0] ?? ''), PHP_EOL);
        $failures++;
    }

    // Detect a swallowed template by content, not size: Blade components expand
    // their bodies, so a template can legitimately compile to a fraction of its
    // source. A literal text node from the first section of the file must still
    // be present in the compiled output.
    $anchor = null;

    foreach (explode("\n", $source) as $line) {
        $trimmed = trim($line);

        // Skip directives, tags, and comments; look for visible text or a
        // distinctive class attribute on an element.
        if (preg_match('/^>\s*([A-Za-z][^<>{}]{12,})\s*</', $trimmed, $matches)) {
            $anchor = trim($matches[1]);
            break;
        }
    }

    if ($anchor !== null && ! str_contains($compiled, $anchor)) {
        printf("  - %s: compiled output is missing %s%s", $relative, var_export($anchor, true), PHP_EOL);
        $failures++;
    }
}

if ($failures > 0) {
    printf("blade lint: %d problem(s)%s", $failures, PHP_EOL);
    exit(1);
}

printf("blade lint: %d view(s) ok%s", count($views), PHP_EOL);
