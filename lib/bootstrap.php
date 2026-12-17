<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('DATA_DIR', APP_ROOT . '/data/runtime');
define('APP_NAME', 'SeatSpark');

if (PHP_SAPI !== 'cli') {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
}

require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/validators.php';
require_once __DIR__ . '/pricing.php';
require_once __DIR__ . '/orders.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/view.php';

storage_init();
