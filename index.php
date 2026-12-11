<?php
require __DIR__ . '/db.php';

$user = currentUser();
if (!$user) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bg = $_POST['bg_color'] ?? '';
    $text = $_POST['text_color'] ?? '';
    if (isColor($bg) && isColor($text)) {
        db()->prepare('UPDATE users SET bg_color = :b, text_color = :t WHERE id = :id')
            ->execute([':b' => $bg, ':t' => $text, ':id' => $user['id']]);
        sendCookies($_COOKIE['auth_token'], $bg, $text);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Главная</title></head>
<body>
<script>
function getCookie(n) {
    var m = document.cookie.match(new RegExp('(?:^|; )' + n + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : null;
}
document.body.style.backgroundColor = getCookie('bg_color') || '#ffffff';
document.body.style.color = getCookie('text_color') || '#000000';
</script>
<h1>Привет, <?= htmlspecialchars($user['login']) ?>!</h1>
<form method="post">
    <p><label>Цвет фона: <input type="color" name="bg_color" value="<?= htmlspecialchars($user['bg_color']) ?>"></label></p>
    <p><label>Цвет текста: <input type="color" name="text_color" value="<?= htmlspecialchars($user['text_color']) ?>"></label></p>
    <button type="submit">Сохранить</button>
</form>
<p><a href="logout.php">Выйти</a></p>
</body>
</html>
