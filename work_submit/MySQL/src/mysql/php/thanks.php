<?php
session_start();
session_destroy();
// post以外だと入力画面に戻す
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_SESSION["name"];
    $age = $_SESSION["age"];
    $gender = $_SESSION["gender"];
    $inquery = $_SESSION["inquery"];
    $request = $_SESSION["request"];
    $display_flg = $_SESSION["display_flg"];
}else{
    header('Location: work.php');
    exit();
}
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="../css/php_work.css">
    </head>
    <body>
        <h2 class="thanks_coment" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="http://localhost:8080/mysql/php/work.php">トップへ戻る</a>
        <?php 
        //echo '<br>';
        //echo $age;
            try {
            //DB名、ユーザー名、パスワードを変数に格納
            $dsn = 'mysql:host=mysql-db-1;dbname=database;charset=utf8';
            $user = 'user';
            $password = 'password';

            $PDO = new PDO($dsn, $user, $password); //PDOでMySQLのデータベースに接続
            $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //PDOのエラーレポートを表示a
        
            $sql = "INSERT INTO  contact_info(name, age, gender, inquery, request, display_flg ) VALUES (:name, :age, :gender, :inquery, :request, :display_flg)"; // テーブルに登録するINSERT INTO文を変数に格納　VALUESはプレースフォルダーで空の値を入れとく
            $stmt = $PDO->prepare($sql); //値が空のままSQL文をセット
            $params = array(':name'=> $name, ':age' => $age, ':gender' => $gender, ':inquery' => $inquery, ':request' => $request, ':display_flg' =>$display_flg); // 挿入する値を配列に格納
            $stmt->execute($params); //挿入する値が入った変数をexecuteにセットしてSQLを実行
            // 接続不備メッセージ
            } catch (PDOException $e) {
            exit('正しく登録できませんでした。' . $e->getMessage());
            }
        ?>
    </body>
</html>