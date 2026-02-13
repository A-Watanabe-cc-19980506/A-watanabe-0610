<?php

const DB_HOST = 'mysql:dbname=database;host=db;charset=utf8';
const DB_USER = 'user';
const DB_PASSWORD = 'password';

try {
    $pdo = new PDO(DB_HOST,DB_USER,DB_PASSWORD,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
    );
} catch (PDOException $e) {
    echo 'DB接続失敗:';
    exit;
}

?>