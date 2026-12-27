<?php
declare(strict_types=1);
/** Страница «Контакты» и форма обратной связи (компонент «контакты»). */
require_once __DIR__ . '/includes/bootstrap.php';

$user = current_user();
$errors = [];
$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name    = trim((string)($_POST['name'] ?? ''));
    $email   = trim((string)($_POST['email'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $body    = trim((string)($_POST['body'] ?? ''));
    $consent = isset($_POST['consent']);

    if (u_strlen($name) < 2) {
        $errors['name'] = 'Укажите имя (не менее 2 символов).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Укажите корректный адрес электронной почты.';
    }
    if (u_strlen($subject) < 3) {
        $errors['subject'] = 'Укажите тему обращения.';
    }
    if (u_strlen($body) < 10) {
        $errors['body'] = 'Опишите задачу подробнее (не менее 10 символов).';
    }
    if (!$consent) {
        $errors['consent'] = 'Необходимо согласие на обработку персональных данных.';
    }

    if (!$errors) {
        $message = Store::insert('messages', [
            'user_id'    => $user['id'] ?? null,
            'name'       => $name,
            'email'      => $email,
            'subject'    => $subject,
            'body'       => $body,
            'created_at' => date('Y-m-d H:i'),
            'status'     => 'new',
            'reply'      => '',
            'replied_at' => '',
        ]);
        flash('success', 'Обращение №' . $message['id'] . ' зарегистрировано. Мы ответим на ' . $email . ' в течение двух рабочих дней.');
        redirect('contacts.php');
    }
}

$pageTitle = 'Контакты';
$pageDesc  = 'Контакты PR-агентства «Резонанс»: телефон, электронная почта, адрес офиса и форма обратной связи.';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Контакты</div>
        <h1>Свяжитесь с нами</h1>
        <p>Расскажите о задаче — подготовим предварительный план коммуникации и оценку в течение двух рабочих дней.</p>
    </div>
</section>
<section>
    <div class="container article-layout">
        <div class="prose">
            <h2>Форма обратной связи</h2>
            <p>Сообщение поступает в личный кабинет сотрудника агентства. Укажите контактные данные и как можно подробнее опишите задачу.</p>

            <?php if ($errors): ?>
                <div class="alert alert--danger">Проверьте заполнение формы: найдено ошибок — <?= count($errors) ?>.</div>
            <?php endif; ?>

            <form class="form" method="post" action="contacts.php" novalidate>
                <?= csrf_field() ?>
                <div class="form-row">
                    <div class="field">
                        <label for="name">Имя <span class="req">*</span></label>
                        <input id="name" name="name" type="text" value="<?= e($_POST['name'] ?? ($user['name'] ?? '')) ?>" required>
                        <?php if (isset($errors['name'])): ?><span class="form-error"><?= e($errors['name']) ?></span><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="email">Электронная почта <span class="req">*</span></label>
                        <input id="email" name="email" type="email" value="<?= e($_POST['email'] ?? ($user['email'] ?? '')) ?>" required>
                        <?php if (isset($errors['email'])): ?><span class="form-error"><?= e($errors['email']) ?></span><?php endif; ?>
                    </div>
                </div>
                <div class="field">
                    <label for="subject">Тема обращения <span class="req">*</span></label>
                    <input id="subject" name="subject" type="text" value="<?= e($_POST['subject'] ?? '') ?>" required>
                    <?php if (isset($errors['subject'])): ?><span class="form-error"><?= e($errors['subject']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="body">Сообщение <span class="req">*</span></label>
                    <textarea id="body" name="body" required><?= e($_POST['body'] ?? '') ?></textarea>
                    <?php if (isset($errors['body'])): ?><span class="form-error"><?= e($errors['body']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label style="display:flex;gap:10px;align-items:flex-start;font-weight:400">
                        <input type="checkbox" name="consent" value="1" style="width:auto;margin-top:4px" <?= isset($_POST['consent']) ? 'checked' : '' ?>>
                        <span>Я согласен на обработку персональных данных для ответа на обращение.</span>
                    </label>
                    <?php if (isset($errors['consent'])): ?><span class="form-error"><?= e($errors['consent']) ?></span><?php endif; ?>
                </div>
                <button class="btn btn--accent" type="submit">Отправить сообщение</button>
            </form>
        </div>

        <aside class="sidebar">
            <div class="sidebar__box">
                <h3>Офис агентства</h3>
                <div class="kv">
                    <dt>Телефон</dt><dd><a href="tel:+74951204567"><?= e(SITE_PHONE) ?></a></dd>
                    <dt>Почта</dt><dd><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></dd>
                    <dt>Адрес</dt><dd><?= e(SITE_ADDRESS) ?></dd>
                    <dt>Режим работы</dt><dd>Пн–Пт, 10:00–19:00</dd>
                </div>
            </div>
            <div class="sidebar__box">
                <h3>Другие способы связи</h3>
                <ul class="sidebar__list">
                    <li><a href="account.php">Личный кабинет клиента</a></li>
                    <li><a href="search.php">Поиск по сайту</a></li>
                    <li><a href="sitemap.php">Карта сайта</a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
