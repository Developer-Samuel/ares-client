<?php

declare(strict_types=1);

use Rector\{
    Config\RectorConfig,
    ValueObject\PhpVersion
};

$sets = require __DIR__ . '/tools/rector/config/sets.php';
$paths = require __DIR__ . '/tools/rector/config/paths.php';
$skip = require __DIR__ . '/tools/rector/config/skip.php';

return static function (RectorConfig $rectorConfig) use ($sets, $paths, $skip): void {
    $rectorConfig->phpVersion(PhpVersion::PHP_82);

    $rectorConfig->sets($sets);
    $rectorConfig->paths($paths);
    $rectorConfig->skip($skip);
};
