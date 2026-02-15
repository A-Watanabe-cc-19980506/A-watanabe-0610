<?php
    $dsn = 'mysql:host=db;dbname=work_mysql;charset=utf8mb4';
    $user = 'root';
    $password = 'password';

    try {
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    } catch (PDOException $e) {
        echo "DB接続失敗: ";
    }
