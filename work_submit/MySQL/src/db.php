<?php
$dsn = 'mysql:host=db;dbname=database;charset=utf8';
$user = 'user';
$password = 'password';

try {
    $pdo = new PDO($dsn, $user, $password);
    //echo "接続成功！";
} catch (PDOException $e) {
    echo "接続失敗: " . $e->getMessage();
}