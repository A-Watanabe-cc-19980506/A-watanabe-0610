<?php

$host = 'db';
$dbname = 'database';
$user = 'user';
$pass = 'password';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    echo 'DB接続失敗';
    echo $e->getMessage();
}
