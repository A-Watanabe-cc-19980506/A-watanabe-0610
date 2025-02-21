<?php

    const DB_HOST = 'mysql:dbname=work;host=db;charset=utf8';
    const DB_USER = 'root';
    const DB_PASSWORD = 'password';

    try{
        $pdo = new PDO(DB_HOST, DB_USER, DB_PASSWORD,);
        // echo '接続成功';
    }catch(PDOException $e){
        echo '接続に失敗しました' . $e->getMessage() . "\n";
        exit();
    }
