<?php
$host = 'db';
$db   = 'database';
$user = 'user';
$pass = 'password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "接続成功"; 
} catch (\PDOException $e) {
    echo "接続失敗: " . $e->getMessage() . "\n";
exit();
}

