<?php
declare(strict_types=1);
/** Карта сайта (отдельная служебная страница, не входит в счёт 5–10 страниц). */
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Карта сайта';
$pageDesc  = 'Карта сайта PR-агентства «Резонанс»: все разделы и материалы сайта.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Карта сайта</div>
        <h1>Карта сайта</h1>
        <p>Полный перечень разделов и материалов. Страницы «Карта сайта» и «404» — служебные и не учитываются в счёте основных страниц сайта.</p>
    </div>
</section>
<section>
    <div class="container">
        <div class="sitemap-grid">
            <div class="sitemap-col">
                <h3>Основные разделы</h3>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="about.php">О агентстве</a></li>
                    <li><a href="services.php">Услуги</a></li>
                    <li><a href="cases.php">Кейсы</a></li>
                    <li><a href="blog.php">Блог</a></li>
                    <li><a href="news.php">Новости</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                    <li><a href="search.php">Поиск по сайту</a></li>
                    <li><a href="account.php">Личный кабинет</a></li>
                </ul>
            </div>
            <div class="sitemap-col">
                <h3>Услуги</h3>
                <ul>
                    <?php foreach (Store::sorted('services', 'order', true) as $s): ?>
                        <li><a href="services.php?slug=<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sitemap-col">
                <h3>Кейсы</h3>
                <ul>
                    <?php foreach (Store::sorted('cases', 'date', true) as $c): ?>
                        <li><a href="cases.php?slug=<?= e($c['slug']) ?>"><?= e($c['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sitemap-col">
                <h3>Блог</h3>
                <ul>
                    <?php foreach (Store::sorted('articles', 'date', true) as $a): ?>
                        <li><a href="blog.php?slug=<?= e($a['slug']) ?>"><?= e($a['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sitemap-col">
                <h3>Новости</h3>
                <ul>
                    <?php foreach (Store::sorted('news', 'date', true) as $n): ?>
                        <li><a href="news.php?slug=<?= e($n['slug']) ?>"><?= e($n['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="sitemap-col">
                <h3>Служебные страницы</h3>
                <ul>
                    <li><a href="sitemap.php">Карта сайта</a></li>
                    <li><a href="theme.php?to=blind">Версия для слабовидящих</a></li>
                    <li><a href="404.php">Страница 404</a></li>
                </ul>
                <p class="muted">Страница 404 отдаётся автоматически при запросе несуществующего адреса.</p>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
