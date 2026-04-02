<?php
$host = 'db';              
$dbname = 'database';      
$user = 'user';            
$password = 'password';   

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $dbh = new PDO($dsn, $user, $password);
  
} catch (PDOException $e) {
    echo "接続失敗: " . $e->getMessage() . "\n";
    exit();
}