<?php
$host = 'db';
$dbname = 'database';
$user = 'user';
$password = 'password';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    echo '❌ 接続失敗: ' . $e->getMessage();
    exit;
}
?>