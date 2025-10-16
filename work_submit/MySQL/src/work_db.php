<?php
    $host = 'db';
    $dbname = 'database';
    $user = 'user';
    $password = 'password';

    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $password);
    } catch (PDOException $e) {
        die('データ取得に失敗しました: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
    }
?>