<?php

declare(strict_types=1);

/**
 * @param string $key
 * @param mixed $default
 *
 * @return mixed
*/
function config(string $key, mixed $default = null): mixed
{
    /** @var array<string, array<string, mixed>> $cache */
    static $cache = [];

    $parts = explode('.', $key, 2);
    $file = $parts[0];
    $section = $parts[1] ?? null;

    if (!isset($cache[$file])) {
        $path = __DIR__ . '/../config/' . $file . '.php';

        /** @var array<string, mixed> $loaded */
        $loaded = file_exists($path) ? require $path : [];
        $cache[$file] = $loaded;
    }

    if ($section === null) {
        return $cache[$file];
    }

    return $cache[$file][$section] ?? $default;
}
