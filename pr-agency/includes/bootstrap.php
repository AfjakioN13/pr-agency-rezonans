<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/store.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('REZONANSID');
    session_start();
}

if (isset($_GET['theme']) && in_array($_GET['theme'], ['blind', 'std'], true)) {
    $_COOKIE['theme'] = $_GET['theme'];
    setcookie('theme', $_GET['theme'], [
        'expires'  => time() + 60 * 60 * 24 * 365,
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
}

$theme = ($_COOKIE['theme'] ?? 'std') === 'blind' ? 'blind' : 'std';
