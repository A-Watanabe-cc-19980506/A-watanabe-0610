<?php
$host = 'db';
$dbname = 'database';
$user = 'user';
$password = 'password';


try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
} catch (PDOException $e) {
    echo '接続エラー: ' . $e->getMessage();
    exit;
}
