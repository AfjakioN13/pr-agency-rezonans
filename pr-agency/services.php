<?php
declare(strict_types=1);
/** Раздел «Услуги»: список услуг и детальная страница услуги (?slug=...). */
require_once __DIR__ . '/includes/bootstrap.php';

$services = Store::sorted('services', 'order', true);
$slug = isset($_GET['slug']) ? (string)$_GET['slug'] : null;
$item = $slug !== null ? Store::bySlug('services', $slug) : null;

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
            <div class="breadcrumbs"><a href="index.php">Главная</a> / <a href="services.php">Услуги</a> / <?= e($item['category']) ?></div>
            <h1><?= e($item['title']) ?></h1>
            <p><?= e($item['excerpt']) ?></p>
        </div>
    </section>
    <section>
        <div class="container article-layout">
            <div class="prose">
                <?= render_body($item['body']) ?>
            </div>
            <aside class="sidebar">
                <div class="sidebar__box">
                    <h3>Стоимость и сроки</h3>
                    <div class="kv">
                        <dt>Стоимость</dt><dd><?= e($item['price_from']) ?></dd>
                        <dt>Срок выполнения</dt><dd><?= e($item['duration']) ?></dd>
                        <dt>Направление</dt><dd><?= e($item['category']) ?></dd>
                    </div>
                    <p style="margin-top:16px"><a class="btn btn--accent btn--block" href="contacts.php">Обсудить задачу</a></p>
                </div>
                <div class="sidebar__box">
                    <h3>Другие услуги</h3>
                    <ul class="sidebar__list">
                        <?php foreach ($services as $s): if ($s['id'] === $item['id']) continue; ?>
                            <li><a href="services.php?slug=<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></li>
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

$pageTitle = 'Услуги';
$pageDesc  = 'Услуги PR-агентства «Резонанс»: PR-стратегия, медиа-рилейшнз, digital-реклама, SMM, брендинг, event и антикризисные коммуникации.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Услуги</div>
        <h1>Услуги агентства</h1>
        <p>Семь направлений, из которых собирается коммуникационная система бренда. Каждое можно заказать отдельно или в составе комплексного проекта.</p>
    </div>
</section>
<section>
    <div class="container">
        <div class="grid grid--3">
            <?php foreach ($services as $s): ?>
                <article class="card">
                    <span class="card__tag card__tag--violet"><?= e($s['category']) ?></span>
                    <h3><a href="services.php?slug=<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></h3>
                    <p><?= e($s['excerpt']) ?></p>
                    <div class="card__meta"><span><?= e($s['price_from']) ?></span><span>Срок: <?= e($s['duration']) ?></span></div>
                    <a class="card__link" href="services.php?slug=<?= e($s['slug']) ?>">Подробнее →</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
