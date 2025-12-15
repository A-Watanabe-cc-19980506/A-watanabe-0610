<?php

$host = 'db';                 
$dbname = 'database';         
$user = 'user';               
$password = 'password';       
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch (PDOException $e) {
    echo "DB接続エラー: " . $e->getMessage();
    exit;
}
