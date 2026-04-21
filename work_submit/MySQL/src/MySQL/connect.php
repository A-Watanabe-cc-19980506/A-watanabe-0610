<?php
$dsn = 'mysql:host=db;dbname=database;charset=utf8';
$user = 'root';
$password = 'password';

try{
    $pdo = new PDO($dsn, $user, $password);
}catch (PDOException $e) {
    echo "接続失敗：" . $e->getMessage();
}