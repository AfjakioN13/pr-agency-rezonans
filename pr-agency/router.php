<?php
declare(strict_types=1);
/**
 * Маршрутизатор для встроенного сервера PHP:
 *   php -S localhost:8080 router.php
 * Повторяет поведение Apache + .htaccess: несуществующие адреса отдают 404.php.
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . '/' . ltrim($path, '/');

if (preg_match('~^/(data|install|includes|sql)/~i', rawurldecode($path))) {
    http_response_code(403);
    exit;
}
if ($path === '/' || is_dir($file)) {
    $index = rtrim($file, '/') . '/index.php';
    if (is_file($index)) {
        require $index;
        return true;
    }
}

if (is_file($file)) {
    return false;
}

http_response_code(404);
define('PR_AGENCY_404', true);
require __DIR__ . '/404.php';
return true;
