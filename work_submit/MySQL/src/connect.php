<?php
 $dbuser = "user";
 $dbpass = "password";
 $server = "db";
 $db = "database";
 $dsn = "mysql:host=$server;dbname=$db;charset=utf8mb4";
try {
    $dbh = new PDO($dsn, $dbuser, $dbpass);
    echo "接続成功!";
    }
    catch (PDOException $e) {
        echo "接続失敗: " . $e->getMessage() . "<br>";
        exit;
    }
?>
