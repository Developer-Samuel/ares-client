<?php

declare(strict_types=1);

require_once 'tools/common/launcher.php';

$returnStorage = launch(
    'tools\\php-cs-fixer\\scripts\\batch\\entrypoints\\run.cmd',
    'tools/php-cs-fixer/scripts/bash/entrypoints/run.sh'
);
exit($returnStorage);
