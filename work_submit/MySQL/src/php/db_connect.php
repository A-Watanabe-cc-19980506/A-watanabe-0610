<?php
$host = 'db'; // docker compose のサービス名
$dbname = 'database';
$user = 'user';
$pass = 'password';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    
} catch (PDOException $e) {
    exit('DB接続エラー: ' . $e->getMessage());
}


