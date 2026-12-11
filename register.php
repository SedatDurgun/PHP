<?php
require __DIR__ . '/db.php';

if (currentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $bg = $_POST['bg_color'] ?? '#ffffff';
    $text = $_POST['text_color'] ?? '#000000';

    if ($login === '' || strlen($password) < 4) {
        $error = 'Логин не должен быть пустым, пароль — не короче 4 символов';
    } elseif (!isColor($bg) || !isColor($text)) {
        $error = 'Неверный цвет';
    } else {
        try {
            db()->prepare('INSERT INTO users (login, password_hash, bg_color, text_color) VALUES (:l, :p, :b, :t)')
                ->execute([':l' => $login, ':p' => password_hash($password, PASSWORD_DEFAULT), ':b' => $bg, ':t' => $text]);
            $id = (int)db()->lastInsertId();
            sendCookies(issueToken($id), $bg, $text);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'Такой логин уже есть'
                : 'Ошибка БД: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Регистрация</title></head>
<body>
<h1>Регистрация</h1>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
    <p><label>Логин: <input name="login" required></label></p>
    <p><label>Пароль: <input type="password" name="password" required></label></p>
    <p><label>Цвет фона: <input type="color" name="bg_color" value="#ffffff"></label></p>
    <p><label>Цвет текста: <input type="color" name="text_color" value="#000000"></label></p>
    <button type="submit">Зарегистрироваться</button>
</form>
<p><a href="login.php">Войти</a></p>
</body>
</html>
