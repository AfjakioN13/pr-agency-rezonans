<?php
declare(strict_types=1);
/** Шапка сайта: подключение стилей, главное меню, переключатель версий. */
$pageTitle  = $pageTitle  ?? SITE_TAGLINE;
$pageDesc   = $pageDesc   ?? 'PR-агентство «Резонанс»: стратегические коммуникации, медиа-рилейшнз, digital-реклама и брендинг.';
$blind      = theme_is_blind();
$user       = current_user();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — PR-агентство «<?= e(SITE_NAME) ?>»</title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234c3df5'/%3E%3Ctext x='16' y='23' font-size='18' font-weight='700' text-anchor='middle' fill='white' font-family='Arial'%3EР%3C/text%3E%3C/svg%3E">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if ($blind): ?>
        <link rel="stylesheet" href="assets/css/accessibility.css">
    <?php endif; ?>
</head>
<body class="<?= $blind ? 'theme-blind' : 'theme-std' ?>">
<a class="skip-link" href="#main">Перейти к содержанию</a>

<header class="site-header">
    <div class="topbar">
        <div class="container topbar__inner">
            <span class="topbar__item"><?= e(SITE_PHONE) ?></span>
            <span class="topbar__item"><?= e(SITE_EMAIL) ?></span>
            <span class="topbar__spacer"></span>
            <a class="theme-toggle" href="theme.php?to=<?= $blind ? 'std' : 'blind' ?>&amp;back=<?= e(current_path()) ?>"
               title="Версия сайта для слабовидящих по ГОСТ Р 52872-2012">
                <?= $blind ? 'Обычная версия' : 'Версия для слабовидящих' ?>
            </a>
        </div>
    </div>

    <div class="container header__inner">
        <a class="logo" href="index.php" aria-label="PR-агентство Резонанс — на главную">
            <span class="logo__mark" aria-hidden="true">Р</span>
            <span class="logo__text"><strong>Резонанс</strong><small>PR-агентство полного цикла</small></span>
        </a>

        <button class="burger" type="button" aria-label="Открыть меню" aria-expanded="false" data-burger>
            <span></span><span></span><span></span>
        </button>

        <nav class="nav" aria-label="Главное меню" data-nav>
            <a href="index.php"<?= is_active('index.php') ? ' class="active"' : '' ?>>Главная</a>
            <a href="about.php"<?= is_active('about.php') ? ' class="active"' : '' ?>>О агентстве</a>
            <a href="services.php"<?= is_active('services.php') ? ' class="active"' : '' ?>>Услуги</a>
            <a href="cases.php"<?= is_active('cases.php') ? ' class="active"' : '' ?>>Кейсы</a>
            <a href="blog.php"<?= is_active('blog.php') ? ' class="active"' : '' ?>>Блог</a>
            <a href="news.php"<?= is_active('news.php') ? ' class="active"' : '' ?>>Новости</a>
            <a href="contacts.php"<?= is_active('contacts.php') ? ' class="active"' : '' ?>>Контакты</a>
            <a href="search.php" class="nav__search" title="Поиск по сайту" aria-label="Поиск по сайту">Поиск</a>
            <a class="btn btn--small" href="account.php"><?= $user ? e($user['name']) : 'Личный кабинет' ?></a>
        </nav>
    </div>
</header>

<?php $flashes = take_flash(); if ($flashes): ?>
    <div class="container flashes">
        <?php foreach ($flashes as $f): ?>
            <div class="alert alert--<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main id="main">
