<?php
$db_user = "user";
$db_pass = "password";
$server = "db";
$db_name = "database";
$dbh = "mysql:host=$server;dbname=$db_name;charset=utf8";

try {
    $pdo = new PDO($dbh, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    echo '接続失敗: ' . $e->getMessage();
    exit();
}
?>

