<?php
declare(strict_types=1);
/** Раздел «Блог»: статьи агентства и детальная страница статьи (?slug=...). */
require_once __DIR__ . '/includes/bootstrap.php';

$articles = Store::sorted('articles', 'date', true);
$slug = isset($_GET['slug']) ? (string)$_GET['slug'] : null;
$item = $slug !== null ? Store::bySlug('articles', $slug) : null;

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
            <div class="breadcrumbs"><a href="index.php">Главная</a> / <a href="blog.php">Блог</a> / <?= e($item['tag']) ?></div>
            <h1><?= e($item['title']) ?></h1>
            <p><?= e($item['author']) ?> · <?= e(fmt_date($item['date'])) ?> · чтение <?= e($item['read_time']) ?></p>
        </div>
    </section>
    <section>
        <div class="container article-layout">
            <article class="prose">
                <?= render_body($item['body']) ?>
                <p style="margin-top:28px"><a class="btn btn--ghost" href="blog.php">← Все статьи</a></p>
            </article>
            <aside class="sidebar">
                <div class="sidebar__box">
                    <h3>Другие статьи</h3>
                    <ul class="sidebar__list">
                        <?php foreach ($articles as $a): if ($a['id'] === $item['id']) continue; ?>
                            <li><a href="blog.php?slug=<?= e($a['slug']) ?>"><?= e($a['title']) ?></a><time datetime="<?= e($a['date']) ?>"><?= e(fmt_date($a['date'])) ?></time></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="sidebar__box">
                    <h3>Нужна консультация?</h3>
                    <p>Расскажите о задаче — подготовим план коммуникации и оценку.</p>
                    <a class="btn btn--accent btn--block" href="contacts.php">Написать нам</a>
                </div>
            </aside>
        </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = 'Блог';
$pageDesc  = 'Блог PR-агентства «Резонанс»: практические статьи о медиа-рилейшнз, оценке эффективности PR, брендинге и антикризисных коммуникациях.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Блог</div>
        <h1>Блог агентства</h1>
        <p>Разбираем практические вопросы коммуникаций: как измерять результат, работать с редакциями и переживать кризисы без потерь для репутации.</p>
    </div>
</section>
<section>
    <div class="container">
        <div class="grid grid--3">
            <?php foreach ($articles as $a): ?>
                <article class="card">
                    <span class="card__tag"><?= e($a['tag']) ?></span>
                    <h3><a href="blog.php?slug=<?= e($a['slug']) ?>"><?= e($a['title']) ?></a></h3>
                    <p><?= e($a['excerpt']) ?></p>
                    <div class="card__meta"><span><?= e(fmt_date($a['date'])) ?></span><span><?= e($a['author']) ?></span><span><?= e($a['read_time']) ?></span></div>
                    <a class="card__link" href="blog.php?slug=<?= e($a['slug']) ?>">Читать статью →</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
