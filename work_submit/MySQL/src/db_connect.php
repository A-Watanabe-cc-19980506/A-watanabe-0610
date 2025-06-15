<?php
$host = 'db';
$dbname = 'database';
$user = 'user';
$pass = 'password';

$dsn = 'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8';

try {
    
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "接続失敗: " . $e->getMessage();
    exit();
}
?>
