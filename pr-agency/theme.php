<?php
declare(strict_types=1);

/**
 * Переключение версии оформления: обычная / для слабовидящих (ГОСТ Р 52872-2012).
 * Выбор сохраняется в cookie theme и действует на всех страницах сайта.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$to = ($_GET['to'] ?? '') === 'blind' ? 'blind' : 'std';
$back = basename((string)($_GET['back'] ?? 'index.php'));
if (!preg_match('/^[a-z0-9_\-]+\.php$/', $back)) {
    $back = 'index.php';
}

setcookie('theme', $to, [
    'expires'  => time() + 60 * 60 * 24 * 365,
    'path'     => '/',
    'samesite' => 'Lax',
]);

header('Location: ' . $back);
exit;
