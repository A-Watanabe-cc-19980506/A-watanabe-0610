<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = 'db';
$dbname = 'database';
$user = 'user';
$password = 'password';

try {
    $dsn = "mysql: host=$host; dbname=$dbname; charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
} catch (PDOException $e) {
    echo "接続に失敗しました: " . $e->getMessage();
    exit();
}
?>
