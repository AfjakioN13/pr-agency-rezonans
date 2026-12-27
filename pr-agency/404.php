<?php
declare(strict_types=1);
/** Страница 404: отдаётся при запросе несуществующего адреса. */
if (!defined('PR_AGENCY_404')) {
    http_response_code(404);
}
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Страница не найдена (404)';
$pageDesc  = 'Запрашиваемая страница не найдена.';
require __DIR__ . '/includes/header.php';
?>
<section class="error-page">
    <div class="container">
        <div class="error-code">404</div>
        <h1>Такой страницы нет</h1>
        <p class="lead" style="max-width:620px;margin:0 auto 26px">Возможно, ссылка устарела или в адресе опечатка. Воспользуйтесь навигацией, поиском или картой сайта.</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn--accent" href="index.php">На главную</a>
            <a class="btn btn--ghost" href="search.php">Поиск по сайту</a>
            <a class="btn btn--ghost" href="sitemap.php">Карта сайта</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
