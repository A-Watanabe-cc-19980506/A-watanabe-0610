<?php
    try {
    //DB名、ユーザー名、パスワードを変数に格納
    $dsn = 'mysql:dbname=database;host=db;charset=utf8';
    $user = 'user';
    $password = 'password';
    
    $PDO = new PDO($dsn, $user, $password); //PDOでMySQLのデータベースに接続
    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //PDOのエラーレポートを表示
    
    $sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request) VALUES (:name, :age, :gender, :question, :display_flg, :request)";  // テーブルに登録するINSERT INTO文を変数に格納　VALUESはプレースフォルダーで空の値を入れとく
    $stmt = $PDO->prepare($sql); //値が空のままSQL文をセット
    $params = array(':name' => $name, ':age' => $age, ':gender' => $gender, ':question' => $question, ':display_flg' => $display_flg, ':request' => $request); // 挿入する値を配列に格納
    $stmt->execute($params); //挿入する値が入った変数をexecuteにセットしてSQLを実行
    } catch (PDOException $e) {
    exit('データベースに接続できませんでした。' . $e->getMessage());
    }
?>