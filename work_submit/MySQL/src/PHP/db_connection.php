<?php
//テスト用Databaseに接続
$dsn = 'mysql:dbname=test_database;host=db';
$user = 'root';
$password = 'password';

try{
    $dbh = new PDO($dsn, $user, $password);

    print('接続に成功しました。<br>');

}catch (PDOException $e){
    print('エラー:'.$e->getMessage());
    die();
}

$dbh = null;

?>
