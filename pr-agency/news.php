<?php
declare(strict_types=1);
/** Лента новостей (компонент «лента новостей») и страница новости (?slug=...). */
require_once __DIR__ . '/includes/bootstrap.php';

$news = Store::sorted('news', 'date', true);
$slug = isset($_GET['slug']) ? (string)$_GET['slug'] : null;
$item = $slug !== null ? Store::bySlug('news', $slug) : null;

if ($slug !== null && $item === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

if ($item) {
    $pageTitle = $item['title'];
    $pageDesc  = excerpt($item['excerpt'], 160);
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="page-head">
        <div class="container">
            <div class="breadcrumbs"><a href="index.php">Главная</a> / <a href="news.php">Новости</a> / <?= e(fmt_date($item['date'])) ?></div>
            <h1><?= e($item['title']) ?></h1>
            <p><?= e(fmt_date($item['date'])) ?></p>
        </div>
    </section>
    <section>
        <div class="container article-layout">
            <article class="prose">
                <?= render_body($item['body']) ?>
                <p style="margin-top:28px"><a class="btn btn--ghost" href="news.php">← Все новости</a></p>
            </article>
            <aside class="sidebar">
                <div class="sidebar__box">
                    <h3>Другие новости</h3>
                    <ul class="sidebar__list">
                        <?php foreach ($news as $n): if ($n['id'] === $item['id']) continue; ?>
                            <li><a href="news.php?slug=<?= e($n['slug']) ?>"><?= e($n['title']) ?></a><time datetime="<?= e($n['date']) ?>"><?= e(fmt_date($n['date'])) ?></time></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = 'Новости';
$pageDesc  = 'Лента новостей PR-агентства «Резонанс»: продукты, события, вебинары и исследования.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Новости</div>
        <h1>Лента новостей</h1>
        <p>События агентства, новые продукты, исследования и открытые мероприятия. Лента обновляется по мере появления информационных поводов.</p>
    </div>
</section>
<section>
    <div class="container">
        <div class="card" style="padding:10px 28px">
            <?php foreach ($news as $n): ?>
                <article class="news-item">
                    <time datetime="<?= e($n['date']) ?>"><?= e(fmt_date($n['date'])) ?></time>
                    <div>
                        <h3><a href="news.php?slug=<?= e($n['slug']) ?>"><?= e($n['title']) ?></a></h3>
                        <p><?= e($n['excerpt']) ?></p>
                        <a class="card__link" href="news.php?slug=<?= e($n['slug']) ?>">Читать →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
