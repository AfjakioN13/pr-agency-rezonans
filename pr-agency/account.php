<?php
declare(strict_types=1);
/**
 * Личный кабинет: вход, регистрация, профиль, обмен сообщениями,
 * а также панель сотрудника (управление пользователями — роль admin,
 * обработка обращений — роли admin, editor).
 */
require_once __DIR__ . '/includes/bootstrap.php';

$user = current_user();
$mode = (string)($_GET['mode'] ?? '');
$messages = Store::all('messages');

/* ---------- Обработка POST-запросов ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'login') {
        $login = trim((string)($_POST['login'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $found = null;
        foreach (Store::all('users') as $u) {
            if (u_lower($u['login']) === u_lower($login)) {
                $found = $u;
                break;
            }
        }
        if ($found && password_verify($password, $found['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$found['id'];
            flash('success', 'Здравствуйте, ' . $found['name'] . '! Вы вошли как ' . role_title($found['role']) . '.');
            redirect('account.php');
        }
        flash('danger', 'Неверный логин или пароль.');
        redirect('account.php?mode=login');
    }

    if ($action === 'register') {
        $login = trim((string)($_POST['login'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $password2 = (string)($_POST['password2'] ?? '');

        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_\-]{3,32}$/', $login)) {
            $errors[] = 'Логин: 3–32 символа, латиница, цифры, дефис и подчёркивание.';
        }
        foreach (Store::all('users') as $u) {
            if (u_lower($u['login']) === u_lower($login)) {
                $errors[] = 'Такой логин уже занят.';
                break;
            }
            if (u_lower($u['email']) === u_lower($email)) {
                $errors[] = 'Пользователь с такой почтой уже зарегистрирован.';
                break;
            }
        }
        if (u_strlen($name) < 2) {
            $errors[] = 'Укажите имя.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Укажите корректный адрес электронной почты.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен содержать не менее 8 символов.';
        }
        if ($password !== $password2) {
            $errors[] = 'Пароли не совпадают.';
        }

        if ($errors) {
            foreach ($errors as $err) {
                flash('danger', $err);
            }
            redirect('account.php?mode=register');
        }

        $created = Store::insert('users', [
            'login' => $login,
            'name' => $name,
            'email' => $email,
            'position' => 'Клиент (самостоятельная регистрация)',
            'role' => 'user',
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => 'self-registration',
        ]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$created['id'];
        flash('success', 'Учётная запись создана. Вам назначена роль «Клиент».');
        redirect('account.php');
    }

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    }

    if (!$user) {
        redirect('account.php?mode=login');
    }

    if ($action === 'send_message') {
        $subject = trim((string)($_POST['subject'] ?? ''));
        $body = trim((string)($_POST['body'] ?? ''));
        if (u_strlen($subject) < 3 || u_strlen($body) < 10) {
            flash('danger', 'Укажите тему (от 3 символов) и текст сообщения (от 10 символов).');
            redirect('account.php');
        }
        Store::insert('messages', [
            'user_id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'subject' => $subject,
            'body' => $body,
            'created_at' => date('Y-m-d H:i'),
            'status' => 'new',
            'reply' => '',
            'replied_at' => '',
        ]);
        flash('success', 'Сообщение отправлено сотрудникам агентства.');
        redirect('account.php');
    }

    if ($action === 'reply' && has_role('admin', 'editor')) {
        $msgId = (int)($_POST['message_id'] ?? 0);
        $reply = trim((string)($_POST['reply'] ?? ''));
        if ($msgId > 0 && u_strlen($reply) >= 2) {
            Store::update('messages', $msgId, [
                'reply' => $reply,
                'status' => 'done',
                'replied_at' => date('Y-m-d H:i'),
            ]);
            flash('success', 'Ответ сохранён и виден пользователю в личном кабинете.');
        } else {
            flash('danger', 'Введите текст ответа.');
        }
        redirect('account.php?mode=messages');
    }

    if ($action === 'create_user' && has_role('admin')) {
        $login = trim((string)($_POST['login'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $role = (string)($_POST['role'] ?? 'user');
        $position = trim((string)($_POST['position'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_\-]{3,32}$/', $login)) {
            $errors[] = 'Логин: 3–32 символа, латиница, цифры, дефис и подчёркивание.';
        }
        foreach (Store::all('users') as $u) {
            if (u_lower($u['login']) === u_lower($login)) {
                $errors[] = 'Пользователь с таким логином уже существует.';
                break;
            }
        }
        if (u_strlen($name) < 2) {
            $errors[] = 'Укажите имя сотрудника.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Укажите корректный адрес электронной почты.';
        }
        if (!isset(ROLE_TITLES[$role])) {
            $errors[] = 'Недопустимая роль.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен содержать не менее 8 символов.';
        }
        if ($errors) {
            foreach ($errors as $err) {
                flash('danger', $err);
            }
            redirect('account.php?mode=users');
        }
        Store::insert('users', [
            'login' => $login,
            'name' => $name,
            'email' => $email,
            'position' => $position !== '' ? $position : role_title($role),
            'role' => $role,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $user['login'],
        ]);
        flash('success', 'Пользователь «' . $login . '» создан с ролью «' . role_title($role) . '».');
        redirect('account.php?mode=users');
    }
}

/* ---------- Доступ к панели сотрудника ---------- */
if ($mode === 'users' && !has_role('admin')) {
    flash('warning', 'Раздел «Пользователи» доступен только администратору.');
    redirect('account.php');
}
if ($mode === 'messages' && !has_role('admin', 'editor')) {
    flash('warning', 'Раздел «Обращения» доступен сотрудникам агентства.');
    redirect('account.php');
}
if (in_array($mode, ['login', 'register'], true) && is_logged()) {
    redirect('account.php');
}

$pageTitle = 'Личный кабинет';
require __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div class="container">
        <div class="breadcrumbs"><a href="index.php">Главная</a> / Личный кабинет</div>
        <h1>Личный кабинет</h1>
        <p>Единая точка входа для клиентов и сотрудников агентства: профиль, обмен сообщениями, управление пользователями.</p>
    </div>
</section>

<section style="padding-top:40px">
    <div class="container">
        <?php if (!$user): ?>
            <div class="auth-wrap">
                <div class="auth-card">
                    <h2>Вход</h2>
                    <p>Войдите, чтобы отправлять сообщения сотрудникам, отслеживать ответы и видеть статусы обращений.</p>
                    <form class="form" method="post" action="account.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="login">
                        <div class="field">
                            <label for="login">Логин</label>
                            <input id="login" name="login" type="text" autocomplete="username" required>
                        </div>
                        <div class="field">
                            <label for="password">Пароль</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required>
                        </div>
                        <button class="btn btn--accent" type="submit">Войти</button>
                    </form>
                    
                </div>
                <div class="auth-card">
                    <h2>Регистрация</h2>
                    <p>Самостоятельное создание учётной записи клиента. Логин — латиница, цифры, дефис и подчёркивание.</p>
                    <form class="form" method="post" action="account.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="register">
                        <div class="form-row">
                            <div class="field">
                                <label for="reg-login">Логин</label>
                                <input id="reg-login" name="login" type="text" required>
                            </div>
                            <div class="field">
                                <label for="reg-name">Имя и фамилия</label>
                                <input id="reg-name" name="name" type="text" required>
                            </div>
                        </div>
                        <div class="field">
                            <label for="reg-email">Электронная почта</label>
                            <input id="reg-email" name="email" type="email" required>
                        </div>
                        <div class="form-row">
                            <div class="field">
                                <label for="reg-password">Пароль (от 8 символов)</label>
                                <input id="reg-password" name="password" type="password" minlength="8" required>
                            </div>
                            <div class="field">
                                <label for="reg-password2">Повторите пароль</label>
                                <input id="reg-password2" name="password2" type="password" minlength="8" required>
                            </div>
                        </div>
                        <button class="btn" type="submit">Зарегистрироваться</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="account-grid">
                <nav class="account-nav" aria-label="Меню личного кабинета">
                    <span class="muted">Вы вошли как</span>
                    <strong style="padding:0 12px 8px"><?= e($user['name']) ?></strong>
                    <a href="account.php"<?= $mode === '' ? ' class="active"' : '' ?>>Профиль и сообщения</a>
                    <?php if (has_role('admin', 'editor')): ?>
                        <a href="account.php?mode=messages"<?= $mode === 'messages' ? ' class="active"' : '' ?>>Обращения пользователей</a>
                    <?php endif; ?>
                    <?php if (has_role('admin')): ?>
                        <a href="account.php?mode=users"<?= $mode === 'users' ? ' class="active"' : '' ?>>Пользователи</a>
                    <?php endif; ?>
                    <form method="post" action="account.php" style="padding:8px 4px 0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="logout">
                        <button class="btn btn--ghost btn--small btn--block" type="submit">Выйти</button>
                    </form>
                </nav>

                <div>
                    <?php if ($mode === 'users' && has_role('admin')): ?>
                        <div class="panel">
                            <h2>Пользователи сайта</h2>
                            <p>Всего учётных записей: <strong><?= count(Store::all('users')) ?></strong>. Роли: администратор — полный доступ и управление пользователями; контент-менеджер — обработка обращений; клиент — личный кабинет и сообщения.</p>
                            <div class="table-wrap">
                                <table class="table">
                                    <thead>
                                    <tr><th>ID</th><th>Логин</th><th>Имя</th><th>Почта</th><th>Роль</th><th>Создан</th><th>Кем создан</th></tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach (Store::all('users') as $u): ?>
                                        <tr>
                                            <td><?= (int)$u['id'] ?></td>
                                            <td><?= e($u['login']) ?></td>
                                            <td><?= e($u['name']) ?></td>
                                            <td><?= e($u['email']) ?></td>
                                            <td><span class="badge badge--<?= e($u['role']) ?>"><?= e(role_title($u['role'])) ?></span></td>
                                            <td><?= e($u['created_at']) ?></td>
                                            <td><?= e($u['created_by'] ?? '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="panel">
                            <h2>Создать пользователя</h2>
                            <p>Сценарий сотрудника: администратор создаёт учётную запись и назначает роль. Пароль хэшируется алгоритмом bcrypt (password_hash) и в открытом виде не хранится.</p>
                            <form class="form" method="post" action="account.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="create_user">
                                <div class="form-row">
                                    <div class="field">
                                        <label for="cu-login">Логин</label>
                                        <input id="cu-login" name="login" type="text" required>
                                    </div>
                                    <div class="field">
                                        <label for="cu-name">Имя и фамилия</label>
                                        <input id="cu-name" name="name" type="text" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label for="cu-email">Электронная почта</label>
                                        <input id="cu-email" name="email" type="email" required>
                                    </div>
                                    <div class="field">
                                        <label for="cu-role">Роль</label>
                                        <select id="cu-role" name="role">
                                            <option value="user">Клиент</option>
                                            <option value="editor">Контент-менеджер</option>
                                            <option value="admin">Администратор</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label for="cu-position">Должность</label>
                                        <input id="cu-position" name="position" type="text" placeholder="Например, менеджер проектов">
                                    </div>
                                    <div class="field">
                                        <label for="cu-password">Пароль (от 8 символов)</label>
                                        <input id="cu-password" name="password" type="password" minlength="8" required>
                                    </div>
                                </div>
                                <button class="btn btn--accent" type="submit">Создать пользователя</button>
                            </form>
                        </div>

                    <?php elseif ($mode === 'messages' && has_role('admin', 'editor')): ?>
                        <div class="panel">
                            <h2>Обращения пользователей</h2>
                            <p>Обращения из формы на странице «Контакты» и сообщения из личных кабинетов. Ответ сохраняется в карточке и становится виден клиенту.</p>
                            <?php foreach (Store::sorted('messages', 'created_at', true) as $m): ?>
                                <div class="card" style="margin-top:16px">
                                    <div class="card__meta">
                                        <span>№<?= (int)$m['id'] ?> · <?= e($m['created_at']) ?></span>
                                        <span class="badge <?= $m['status'] === 'done' ? 'badge--done' : 'badge--new' ?>"><?= $m['status'] === 'done' ? 'обработано' : 'новое' ?></span>
                                    </div>
                                    <h3 style="font-size:19px;margin:4px 0"><?= e($m['subject']) ?></h3>
                                    <p><strong><?= e($m['name']) ?></strong> · <?= e($m['email']) ?></p>
                                    <p><?= nl2br(e($m['body'])) ?></p>
                                    <?php if (!empty($m['reply'])): ?>
                                        <div class="alert alert--success" style="margin:8px 0 0"><strong>Ответ от <?= e($m['replied_at']) ?>:</strong><br><?= nl2br(e($m['reply'])) ?></div>
                                    <?php endif; ?>
                                    <form class="form" method="post" action="account.php" style="margin-top:12px">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="reply">
                                        <input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>">
                                        <div class="field">
                                            <label for="reply-<?= (int)$m['id'] ?>">Ответ пользователю</label>
                                            <textarea id="reply-<?= (int)$m['id'] ?>" name="reply" style="min-height:80px" required><?= e($m['reply'] ?? '') ?></textarea>
                                        </div>
                                        <button class="btn btn--small" type="submit">Сохранить ответ</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php else: ?>
                        <div class="panel">
                            <h2>Профиль</h2>
                            <dl class="kv">
                                <dt>Имя</dt><dd><?= e($user['name']) ?></dd>
                                <dt>Логин</dt><dd><?= e($user['login']) ?></dd>
                                <dt>Электронная почта</dt><dd><?= e($user['email']) ?></dd>
                                <dt>Роль</dt><dd><?= e(role_title($user['role'])) ?></dd>
                                <dt>Должность</dt><dd><?= e($user['position'] ?? '—') ?></dd>
                                <dt>Дата регистрации</dt><dd><?= e($user['created_at']) ?></dd>
                            </dl>
                        </div>

                        <div class="panel">
                            <h2>Новое сообщение сотрудникам</h2>
                            <?php if (has_role('admin', 'editor')): ?>
                                <div class="alert alert--info">Вы вошли как сотрудник: новые обращения клиентов доступны в разделе «Обращения пользователей».</div>
                            <?php endif; ?>
                            <form class="form" method="post" action="account.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="send_message">
                                <div class="field">
                                    <label for="msg-subject">Тема</label>
                                    <input id="msg-subject" name="subject" type="text" required>
                                </div>
                                <div class="field">
                                    <label for="msg-body">Сообщение</label>
                                    <textarea id="msg-body" name="body" required></textarea>
                                </div>
                                <button class="btn btn--accent" type="submit">Отправить</button>
                            </form>
                        </div>

                        <div class="panel">
                            <h2>Мои сообщения</h2>
                            <?php
                            $mine = array_filter(Store::sorted('messages', 'created_at', true), fn($m) => (int)($m['user_id'] ?? 0) === (int)$user['id']);
                            ?>
                            <?php if (!$mine): ?>
                                <p>Вы ещё не отправляли сообщений.</p>
                            <?php else: ?>
                                <?php foreach ($mine as $m): ?>
                                    <div class="card" style="margin-top:16px">
                                        <div class="card__meta">
                                            <span><?= e($m['created_at']) ?></span>
                                            <span class="badge <?= $m['status'] === 'done' ? 'badge--done' : 'badge--new' ?>"><?= $m['status'] === 'done' ? 'есть ответ' : 'в обработке' ?></span>
                                        </div>
                                        <h3 style="font-size:19px;margin:4px 0"><?= e($m['subject']) ?></h3>
                                        <p><?= nl2br(e($m['body'])) ?></p>
                                        <?php if (!empty($m['reply'])): ?>
                                            <div class="alert alert--success" style="margin:8px 0 0"><strong>Ответ агентства:</strong><br><?= nl2br(e($m['reply'])) ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
