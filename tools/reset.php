<?php
// Restore runtime data to the seed state:  php tools/reset.php
declare(strict_types=1);

$runtime = dirname(__DIR__) . '/data/runtime';
foreach (glob($runtime . '/*.json') ?: [] as $file) {
    unlink($file);
}
require dirname(__DIR__) . '/lib/bootstrap.php';
echo "Data reset to seed state in data/runtime/\n";
