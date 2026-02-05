<?php

$host = 'db';
$port = 3306;     
$dbname = 'database';
$user = 'user';
$pass = 'password';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

} catch (PDOException $e) {
    echo "DB接続失敗: " . $e->getMessage();
    exit;
}
