<?php
$dsn = 'mysql:host=db;dbname=my_form_db;charset=utf8mb4';
$user = 'user';
$password = 'password';

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    echo 'エラー: ' . $exception->getMessage();
    exit;
}