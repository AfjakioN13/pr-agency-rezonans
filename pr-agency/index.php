<?php
declare(strict_types=1);
/** Главная страница: баннер-слайдер, услуги, кейсы, лента новостей, CTA. */
require_once __DIR__ . '/includes/bootstrap.php';

$banners  = Store::sorted('banners', 'order', false);
$services = Store::all('services');
$cases    = array_slice(Store::sorted('cases', 'date', true), 0, 3);
$news     = Store::sorted('news', 'date', true, 4);

$pageTitle = 'Главная';
$pageDesc  = 'PR-агентство «Резонанс»: стратегические коммуникации, медиа-рилейшнз, digital-реклама, SMM, брендинг и антикризисный PR.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="slider" data-slider>
            <?php foreach ($banners as $i => $b): ?>
                <div class="slide<?= $i === 0 ? ' is-active' : '' ?>">
                    <span class="slide__tag"><?= e($b['tag']) ?></span>
                    <h1><?= e($b['title']) ?></h1>
                    <p><?= e($b['text']) ?></p>
                    <div class="slide__actions">
                        <a class="btn btn--accent" href="<?= e($b['link']) ?>"><?= e($b['button']) ?></a>
                        <a class="btn btn--light" href="services.php">Все услуги</a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="slider__dots" role="tablist" aria-label="Баннеры">
                <?php foreach ($banners as $i => $b): ?>
                    <button class="slider__dot<?= $i === 0 ? ' is-active' : '' ?>" type="button"
                            aria-label="Баннер <?= $i + 1 ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="hero__stats">
            <div class="hero__stat"><strong>9 лет</strong><span>на рынке коммуникаций</span></div>
            <div class="hero__stat"><strong>140+</strong><span>реализованных проектов</span></div>
            <div class="hero__stat"><strong>2 800+</strong><span>публикаций в СМИ</span></div>
            <div class="hero__stat"><strong>17</strong><span>место в отраслевом рейтинге</span></div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Услуги</span>
                <h2>Что мы делаем</h2>
                <p>Соединяем стратегию, медиа, креатив и аналитику в единую систему коммуникаций бренда.</p>
            </div>
            <a class="btn btn--ghost" href="services.php">Все услуги</a>
        </div>
        <div class="grid grid--3">
            <?php foreach (array_slice($services, 0, 6) as $s): ?>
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

<section style="background:#fff;border-block:1px solid var(--line)">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Кейсы</span>
                <h2>Результаты, которые можно измерить</h2>
            </div>
            <a class="btn btn--ghost" href="cases.php">Все кейсы</a>
        </div>
        <div class="grid grid--3">
            <?php foreach ($cases as $c): ?>
                <article class="card">
                    <span class="card__tag card__tag--mint"><?= e($c['industry']) ?></span>
                    <h3><a href="cases.php?slug=<?= e($c['slug']) ?>"><?= e($c['title']) ?></a></h3>
                    <p><?= e($c['excerpt']) ?></p>
                    <div class="card__metrics">
                        <?php foreach (array_slice($c['metrics'], 0, 3) as $m): ?>
                            <div class="card__metric"><strong><?= e($m['value']) ?></strong><span><?= e($m['label']) ?></span></div>
                        <?php endforeach; ?>
                    </div>
                    <a class="card__link" href="cases.php?slug=<?= e($c['slug']) ?>">Читать кейс →</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Лента новостей</span>
                <h2>Что происходит в агентстве</h2>
            </div>
            <a class="btn btn--ghost" href="news.php">Все новости</a>
        </div>
        <div class="card" style="padding:10px 28px">
            <?php foreach ($news as $n): ?>
                <article class="news-item">
                    <time datetime="<?= e($n['date']) ?>"><?= e(fmt_date($n['date'])) ?></time>
                    <div>
                        <h3><a href="news.php?slug=<?= e($n['slug']) ?>"><?= e($n['title']) ?></a></h3>
                        <p><?= e($n['excerpt']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section style="padding-top:0">
    <div class="container">
        <div class="cta">
            <div>
                <h2>Обсудим коммуникацию вашего бренда?</h2>
                <p>Подготовим предварительный план и оценку в течение двух рабочих дней.</p>
            </div>
            <a class="btn btn--light" href="contacts.php">Оставить заявку</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
