<?php
require __DIR__ . '/db.php';

$user = currentUser();
if ($user) {
    db()->prepare('UPDATE users SET auth_token = NULL WHERE id = :id')->execute([':id' => $user['id']]);
}
foreach (['auth_token', 'bg_color', 'text_color'] as $name) {
    setcookie($name, '', ['expires' => time() - 3600, 'path' => '/']);
}
header('Location: login.php');
exit;
