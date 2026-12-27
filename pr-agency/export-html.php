<?php
declare(strict_types=1);
/**
 * Экспорт статических HTML-копий страниц сайта в папку html/.
 * Запуск: php export-html.php
 * Нужен для сдачи файлов в формате *.html (основной сайт работает на *.php).
 * В копиях сохранены относительные пути к CSS/JS (../assets/…) и ссылки
 * переписаны с .php на .html.
 */
if (PHP_SAPI !== 'cli') {
    exit('Запускайте из командной строки: php export-html.php');
}

$outDir = __DIR__ . '/html';
if (!is_dir($outDir)) {
    mkdir($outDir, 0775, true);
}

$pages = [
    'index'    => 'index.php',
    'about'    => 'about.php',
    'services' => 'services.php',
    'cases'    => 'cases.php',
    'blog'     => 'blog.php',
    'news'     => 'news.php',
    'contacts' => 'contacts.php',
    'search'   => 'search.php',
    'account'  => 'account.php',
    'sitemap'  => 'sitemap.php',
    '404'      => '404.php',
];

$renames = [
    'href="assets/' => 'href="../assets/',
    'src="assets/'  => 'src="../assets/',
    'url(assets/'   => 'url(../assets/',
];

$names = array_keys($pages);
foreach ($pages as $name => $file) {
    $_GET = [];
    $_POST = [];
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/' . $file;
    $_SERVER['PHP_SELF'] = '/' . $file;

    ob_start();
    require __DIR__ . '/' . $file;
    $html = (string)ob_get_clean();

    foreach ($renames as $from => $to) {
        $html = str_replace($from, $to, $html);
    }

    // Детальные страницы (?slug=…) в статической копии ведут на список раздела.
    $html = preg_replace('/href="([a-z0-9_\-]+)\.php\?slug=[^"]*"/iu', 'href="$1.html"', $html);
    // Служебные ссылки с параметрами (?mode=…, ?theme=…, ?to=…) — на соответствующий .html или на PHP-обработчик.
    $html = preg_replace('/href="account\.php\?[^"]*"/iu', 'href="account.html"', $html);
    $html = preg_replace('/href="search\.php\?q=([^"]*)"/iu', 'href="search.html"', $html);
    // Обычные ссылки .php → .html
    $html = preg_replace('/href="([a-z0-9_\-]+)\.php([^"?][^"]*)?"/iu', 'href="$1.html$2"', $html);

    $comment = "<!-- Статическая HTML-копия страницы «{$file}» учебного сайта PR-агентства «Резонанс».\n"
        . "     Основная версия проекта работает на PHP: pr-agency/{$file}. Копия создана для файлов формата *.html. -->\n";
    $html = preg_replace('/^<!DOCTYPE html>/i', '<!DOCTYPE html>' . "\n" . $comment, $html, 1);

    file_put_contents($outDir . '/' . $name . '.html', $html);
    echo str_pad($name . '.html', 16) . ' ← ' . $file . ' (' . strlen($html) . " байт)\n";
}

echo 'Готово: ' . $outDir . PHP_EOL;
