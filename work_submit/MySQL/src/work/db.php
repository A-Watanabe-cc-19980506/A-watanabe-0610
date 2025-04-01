<?php
try {
    $dsn = 'mysql:host=db;dbname=database;charset=utf8';
    $username = 'user';
    $password = 'password';
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    echo "接続失敗". $e->getMessage();
}
?>