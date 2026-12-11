<?php
require __DIR__ . '/db.php';

if (currentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = db()->prepare('SELECT * FROM users WHERE login = :l');
    $st->execute([':l' => trim($_POST['login'] ?? '')]);
    $user = $st->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        sendCookies(issueToken((int)$user['id']), $user['bg_color'], $user['text_color']);
        header('Location: index.php');
        exit;
    }
    $error = 'Неверный логин или пароль';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Вход</title></head>
<body>
<h1>Вход</h1>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
    <p><label>Логин: <input name="login" required></label></p>
    <p><label>Пароль: <input type="password" name="password" required></label></p>
    <button type="submit">Войти</button>
</form>
<p><a href="register.php">Регистрация</a></p>
</body>
</html>
