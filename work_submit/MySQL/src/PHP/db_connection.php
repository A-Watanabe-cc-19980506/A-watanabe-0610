<?php
//データベース接続情報
define('DSN', 'mysql:dbname=database;host=db');
define('DB_USERNAME', 'user');
define('DB_PASSWORD', 'password');

function db_connect(){
    try {
        $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
        return $dbh;
    } catch (PDOException $e) {
        exit();
    }
}
