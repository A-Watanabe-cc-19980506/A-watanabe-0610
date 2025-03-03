<?php
//データベース接続情報
define('DSN', 'mysql:dbname=contact;host=db');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'password');

function db_connect(){
    try {
        $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
        // print('接続に成功しました。<br>');
        return $dbh;
    } catch (PDOException $e) {
        // print('エラー:' . $e->getMessage());
        exit();
    }
}
