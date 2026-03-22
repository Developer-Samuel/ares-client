<?php

declare(strict_types=1);

use PhpCsFixer\{
    Config,
    Finder
};

$paths = require __DIR__ . '/tools/php-cs-fixer/config/finder.php';
$rules = require __DIR__ . '/tools/php-cs-fixer/config/rules.php';

$finder = Finder::create()
    ->in($paths['in'])
    ->name('*.php')
    ->exclude($paths['exclude']);

return (new Config())
    ->setRiskyAllowed(true)
    ->setFinder($finder)
    ->setRules($rules);
