<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/config.php';
require __DIR__ . '/includes/store.php';
if (file_exists(DATA_DIR . '/users.json')) {
    exit("Файл пользователей уже существует. Данные не изменены.\n");
}
$users = [];
foreach (['admin'=>'admin','editor'=>'editor','client'=>'user'] as $login=>$role) {
    $password = bin2hex(random_bytes(12));
    $users[] = [
        'id'=>count($users)+1, 'login'=>$login, 'name'=>ROLE_TITLES[$role],
        'email'=>$login.'@example.org', 'role'=>$role, 'position'=>ROLE_TITLES[$role],
        'password_hash'=>password_hash($password,PASSWORD_DEFAULT),
        'created_at'=>date('Y-m-d H:i:s'), 'created_by'=>'setup'
    ];
    echo "$login : $password\n";
}
Store::save('users',$users);
if (!file_exists(DATA_DIR . '/messages.json')) { Store::save('messages',[]); }
