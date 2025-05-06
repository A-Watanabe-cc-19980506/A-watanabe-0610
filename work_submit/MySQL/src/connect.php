<?php
$dbuser = "user";
$dbpass = "password";
$server = "db";
$dbname = "database";
$dsn = "mysql:host=$server;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
    ]);
} catch (PDOException $e) {
    exit('DB接続エラー: ' . $e->getMessage());
}
?>
