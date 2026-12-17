<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
csrf_check();
$_SESSION = [];
session_regenerate_id(true);
flash('You have been logged out.');
redirect('index.php');
