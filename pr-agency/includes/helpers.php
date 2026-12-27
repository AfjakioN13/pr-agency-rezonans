<?php
declare(strict_types=1);

/**
 * Вспомогательные функции: экранирование, UTF-8 без mbstring,
 * CSRF, флеш-сообщения, авторизация и проверка ролей.
 */

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Приведение кириллицы к нижнему регистру без расширения mbstring. */
function u_lower(string $value): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }
    static $from = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯABCDEFGHIJKLMNOPQRSTUVWXYZ';
    static $to   = 'абвгдеёжзийклмнопрстуфхцчшщъыьэюяabcdefghijklmnopqrstuvwxyz';
    return strtr($value, $from, $to);
}

/** Обрезка UTF-8 строки без расширения mbstring. */
function u_substr(string $value, int $start, ?int $length = null): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($value, $start, $length, 'UTF-8');
    }
    if ($length === null) {
        return substr($value, $start);
    }
    return iconv_substr($value, $start, $length, 'UTF-8');
}

function u_strlen(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    return (int)iconv_strlen($value, 'UTF-8');
}

function excerpt(string $text, int $limit = 180): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    if (u_strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(u_substr($text, 0, $limit - 1), " ,.;:—-") . '…';
}

function fmt_date(string $iso): string
{
    $months = [1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
    $time = strtotime($iso);
    if ($time === false) {
        return $iso;
    }
    return date('j', $time) . ' ' . $months[(int)date('n', $time)] . ' ' . date('Y', $time);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Сессия устарела. Обновите страницу и повторите отправку.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flash(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function current_path(): string
{
    return basename((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)) ?: 'index.php';
}

function is_active(string $page): bool
{
    return current_path() === $page;
}

/* ---------- Авторизация и роли ---------- */

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return Store::find('users', (int)$_SESSION['user_id']);
}

function is_logged(): bool
{
    return current_user() !== null;
}

function has_role(string ...$roles): bool
{
    $user = current_user();
    return $user !== null && in_array($user['role'], $roles, true);
}

function require_login(): void
{
    if (!is_logged()) {
        flash('warning', 'Войдите в личный кабинет, чтобы продолжить.');
        redirect('account.php?mode=login');
    }
}

function require_role(string ...$roles): void
{
    require_login();
    if (!has_role(...$roles)) {
        http_response_code(403);
        flash('danger', 'Недостаточно прав для этого действия.');
        redirect('account.php');
    }
}

function role_title(string $role): string
{
    return ROLE_TITLES[$role] ?? $role;
}

function theme_is_blind(): bool
{
    return ($_COOKIE['theme'] ?? 'std') === 'blind';
}

/** Ссылка с сохранением выбранной темы (тема хранится в cookie). */
function url(string $page, array $params = []): string
{
    if ($params) {
        $page .= '?' . http_build_query($params);
    }
    return $page;
}

/**
 * Рендер текста материала: строки «## Заголовок» — подзаголовки,
 * строки «- пункт» — маркированный список, остальные — абзацы.
 */
function render_body(array $body): string
{
    $html = '';
    $inList = false;
    foreach ($body as $line) {
        if (str_starts_with($line, '## ')) {
            if ($inList) { $html .= "</ul>\n"; $inList = false; }
            $html .= '<h3>' . e(substr($line, 3)) . "</h3>\n";
        } elseif (str_starts_with($line, '- ')) {
            if (!$inList) { $html .= "<ul>\n"; $inList = true; }
            $html .= '<li>' . e(substr($line, 2)) . "</li>\n";
        } else {
            if ($inList) { $html .= "</ul>\n"; $inList = false; }
            $html .= '<p>' . e($line) . "</p>\n";
        }
    }
    if ($inList) {
        $html .= "</ul>\n";
    }
    return $html;
}

/** Подсветка совпадений в результатах поиска. */
function highlight(string $text, string $query): string
{
    $safe = e($text);
    if ($query === '') {
        return $safe;
    }
    $pos = stripos($safe, e($query));
    if ($pos === false) {
        return $safe;
    }
    return substr_replace($safe, '<mark>' . e($query) . '</mark>', $pos, u_strlen($query));
}

