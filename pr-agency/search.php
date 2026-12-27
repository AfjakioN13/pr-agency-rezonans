<?php
declare(strict_types=1);
/** Поиск по сайту (компонент «поиск по сайту»): ищет по услугам, кейсам, статьям и новостям. */
require_once __DIR__ . '/includes/bootstrap.php';

$query = trim((string)($_GET['q'] ?? ''));
$results = [];

if ($query !== '' && u_strlen($query) >= 2) {
    $needle = u_lower($query);

    $sources = [
        ['name' => 'services', 'label' => 'Услуга', 'page' => 'services.php', 'extra' => 'category'],
        ['name' => 'cases',    'label' => 'Кейс',   'page' => 'cases.php',    'extra' => 'industry'],
        ['name' => 'articles', 'label' => 'Статья', 'page' => 'blog.php',     'extra' => 'tag'],
        ['name' => 'news',     'label' => 'Новость', 'page' => 'news.php',    'extra' => ''],
    ];

    foreach ($sources as $src) {
        foreach (Store::all($src['name']) as $row) {
            $haystack = u_lower($row['title'] . ' ' . ($row['excerpt'] ?? '') . ' ' . implode(' ', $row['body'] ?? []));
            if (str_contains($haystack, $needle)) {
                $results[] = [
                    'label' => $src['label'],
                    'tag'   => $src['extra'] !== '' ? ($row[$src['extra']] ?? '') : '',
                    'title' => $row['title'],
                    'excerpt' => $row['excerpt'] ?? '',
                    'url'   => $src['page'] . '?slug=' . rawurlencode($row['slug']),
                    'date'  => $row['date'] ?? '',
                ];
            }
        }
    }
}

$pageTitle = $query !== '' ? 'Поиск: ' . $query : 'Поиск по сайту';
$pageDesc  = 'Поиск по материалам сайта PR-агентства «Резонанс»: услуги, кейсы, статьи блога и новости.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Поиск</div>
        <h1>Поиск по сайту</h1>
        <p>Ищет по названиям и текстам услуг, кейсов, статей блога и новостей. Введите запрос длиной от двух символов.</p>
    </div>
</section>
<section>
    <div class="container">
        <form class="search-hero" method="get" action="search.php" role="search">
            <label class="skip-link" for="q">Поисковый запрос</label>
            <input id="q" name="q" type="search" value="<?= e($query) ?>" placeholder="Например: медиа-рилейшнз, кризис, брендинг…" minlength="2" required>
            <button class="btn btn--accent" type="submit">Найти</button>
        </form>

        <?php if ($query !== '' && u_strlen($query) < 2): ?>
            <div class="alert alert--warning">Запрос слишком короткий — введите не менее двух символов.</div>
        <?php elseif ($query !== ''): ?>
            <p class="lead" style="margin-top:26px">По запросу «<?= e($query) ?>» найдено материалов: <strong><?= count($results) ?></strong>.</p>
            <?php if ($results): ?>
                <div class="card" style="padding:10px 28px;margin-top:16px">
                    <?php foreach ($results as $r): ?>
                        <article class="result">
                            <span class="card__tag card__tag--violet"><?= e($r['label']) ?><?= $r['tag'] !== '' ? ' · ' . e($r['tag']) : '' ?></span>
                            <h3><a href="<?= e($r['url']) ?>"><?= e($r['title']) ?></a></h3>
                            <p><?= e(excerpt($r['excerpt'], 220)) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert--info">Ничего не найдено. Попробуйте изменить формулировку запроса — например, «кризис», «бренд», «SMM», «медиа».</div>
            <?php endif; ?>
        <?php else: ?>
            <div class="grid grid--3" style="margin-top:28px">
                <div class="card"><h3>Популярные темы</h3><p>Попробуйте искать по темам: <a href="search.php?q=медиа">медиа</a>, <a href="search.php?q=бренд">бренд</a>, <a href="search.php?q=кризис">кризис</a>, <a href="search.php?q=SMM">SMM</a>.</p></div>
                <div class="card"><h3>Что искать</h3><p>Поиск охватывает разделы «Услуги», «Кейсы», «Блог» и «Новости» — всего более 20 материалов.</p></div>
                <div class="card"><h3>Не нашли ответ?</h3><p>Задайте вопрос напрямую через <a href="contacts.php">форму обратной связи</a>.</p></div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
