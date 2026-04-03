<?php
$host = 'db';              
$dbname = 'database';      
$user = 'user';            
$password = 'password';   

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $dbh = new PDO($dsn, $user, $password);

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "データベース接続に失敗しました";
    exit();
}