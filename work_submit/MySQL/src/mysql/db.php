<?php
    function getDbConnection(){
        //DB名、ユーザー名、パスワードを変数に格納
        $dsn = 'mysql:dbname=database;host=db;charset=utf8';
        $user = 'user';
        $password = 'password';
        try {
            $PDO = new PDO($dsn, $user, $password); //PDOでMySQLのデータベースに接続
            return $PDO;
        } catch (PDOException $e) {
            echo 'データベースに接続できませんでした。' . $e->getMessage();
            exit();
        }
    }
    
?>