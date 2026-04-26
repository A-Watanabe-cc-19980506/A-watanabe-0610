<?php
define('DB_USERNAME','user');
define('DB_PASSWORD','password');
define('DSN','mysql:host=db; dbname=database; charset=utf8mb4');
function db_connect() {
    try {
        $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
        // エラーモードを例外に設定
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // 接続したオブジェクト
        return $dbh;
    } catch (PDOException $e) {
        // 接続失敗時はプログラムを止めてエラーを表示
        error_log($e->getMessage());
        exit("システムエラーが発生しました。時間をおいて再度お試しください。");
    }
}