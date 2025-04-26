<?php
define('DB_USERNAME', 'user');
define('DB_PASSWORD', 'password');
define('DSN', 'mysql:host=db; dbname=database; charset=utf8');
function db_connect()
{
    try {
        $dbh = new PDO(DSN, DB_USERNAME, DB_PASSWORD);
        //例外処理を投げるようにする（throw）
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //接続状況の確認
        $msg = "MySQL への接続確認が取れました。";
    } catch (PDOException $e) {
        $isConnect = false;
        $msg = "MySQL への接続に失敗しました。<br>(" . $e->getMessage() . ")";
    }
    return $dbh;


}
?>