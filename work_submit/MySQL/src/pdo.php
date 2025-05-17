<?php
    $dbh = new PDO("mysql:host=db;dbname=database", "user", "password");
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // エラーモードを例外に設定
?>