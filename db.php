<?php

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=MySQL-8.4;dbname=php_Durgun;charset=utf8mb4',
            'durgun',
            'durgun',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function isColor(string $c): bool
{
    return (bool)preg_match('/^#[0-9a-fA-F]{6}$/', $c);
}

function sendCookies(string $token, string $bg, string $text): void
{
    $opt = ['expires' => time() + 30 * 24 * 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
    setcookie('auth_token', $token, $opt);
    setcookie('bg_color', $bg, ['httponly' => false] + $opt);
    setcookie('text_color', $text, ['httponly' => false] + $opt);
}

function issueToken(int $userId): string
{
    $token = bin2hex(random_bytes(32));
    db()->prepare('UPDATE users SET auth_token = :h WHERE id = :id')
        ->execute([':h' => hash('sha256', $token), ':id' => $userId]);
    return $token;
}

function currentUser(): ?array
{
    $token = $_COOKIE['auth_token'] ?? '';
    if (!is_string($token) || !preg_match('/^[0-9a-f]{64}$/', $token)) {
        return null;
    }
    $st = db()->prepare('SELECT * FROM users WHERE auth_token = :h');
    $st->execute([':h' => hash('sha256', $token)]);
    return $st->fetch() ?: null;
}
