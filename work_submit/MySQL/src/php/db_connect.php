<?php

const DB_HOST = 'mysql:dbname=contact;host=db;charset=utf8';
const MYSQL_USER = 'user';
const MYSQL_PASSWORD = 'password';

try {
    $pdo = new PDO(DB_HOST, MYSQL_USER, MYSQL_PASSWORD, [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    echo '接続失敗' . $e->getMessage() . "\n";
    exit();
}
