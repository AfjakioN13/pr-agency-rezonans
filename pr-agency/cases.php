<?php
declare(strict_types=1);
/** Раздел «Кейсы»: портфолио проектов и детальная страница кейса (?slug=...). */
require_once __DIR__ . '/includes/bootstrap.php';

$cases = Store::sorted('cases', 'date', true);
$slug = isset($_GET['slug']) ? (string)$_GET['slug'] : null;
$item = $slug !== null ? Store::bySlug('cases', $slug) : null;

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
            <div class="breadcrumbs"><a href="index.php">Главная</a> / <a href="cases.php">Кейсы</a> / <?= e($item['industry']) ?></div>
            <h1><?= e($item['title']) ?></h1>
            <p>Клиент: <?= e($item['client']) ?> · <?= e(fmt_date($item['date'])) ?></p>
        </div>
    </section>
    <section>
        <div class="container article-layout">
            <div class="prose">
                <?= render_body($item['body']) ?>
            </div>
            <aside class="sidebar">
                <div class="sidebar__box">
                    <h3>Результаты проекта</h3>
                    <?php foreach ($item['metrics'] as $m): ?>
                        <div class="card__metric" style="margin-bottom:14px">
                            <strong><?= e($m['value']) ?></strong>
                            <span><?= e($m['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <p style="margin-top:16px"><a class="btn btn--accent btn--block" href="contacts.php">Хочу похожий проект</a></p>
                </div>
                <div class="sidebar__box">
                    <h3>Другие кейсы</h3>
                    <ul class="sidebar__list">
                        <?php foreach ($cases as $c): if ($c['id'] === $item['id']) continue; ?>
                            <li><a href="cases.php?slug=<?= e($c['slug']) ?>"><?= e($c['title']) ?></a></li>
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

$pageTitle = 'Кейсы';
$pageDesc  = 'Кейсы PR-агентства «Резонанс»: медиа-кампании, запуски, ребрендинг, антикризисные коммуникации и SMM-проекты.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Кейсы</div>
        <h1>Кейсы агентства</h1>
        <p>Шесть проектов из разных отраслей — от медицины и финансов до событий. В каждом главное — измеримый результат для бизнеса заказчика.</p>
    </div>
</section>
<section>
    <div class="container">
        <div class="grid grid--3">
            <?php foreach ($cases as $c): ?>
                <article class="card">
                    <span class="card__tag card__tag--mint"><?= e($c['industry']) ?></span>
                    <h3><a href="cases.php?slug=<?= e($c['slug']) ?>"><?= e($c['title']) ?></a></h3>
                    <p><?= e($c['excerpt']) ?></p>
                    <div class="card__metrics">
                        <?php foreach ($c['metrics'] as $m): ?>
                            <div class="card__metric"><strong><?= e($m['value']) ?></strong><span><?= e($m['label']) ?></span></div>
                        <?php endforeach; ?>
                    </div>
                    <a class="card__link" href="cases.php?slug=<?= e($c['slug']) ?>">Читать кейс →</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
