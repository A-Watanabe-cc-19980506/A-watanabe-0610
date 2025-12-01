<?php
function db_connect()
{
    $host = 'db';
    $dbname = 'database';
    $user = 'user';
    $password = 'password';

    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        exit("PDO接続エラー: " . $e->getMessage());
    }
}
