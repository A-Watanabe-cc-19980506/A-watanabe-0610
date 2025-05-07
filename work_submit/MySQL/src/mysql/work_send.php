<?php
    session_start();
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $name = $_SESSION["name"];
        $age = $_SESSION["age"];
        $gender = $_SESSION["gender"];
        $question = $_SESSION["question"];
        $request = $_SESSION["request"];
        $display_flg = $_SESSION["display_flg"];
    }else{
        header('Location: work_index.php');
        exit();
    }
    
    //DB接続専用ファイルを読み込む
    require_once 'db.php';
    $PDO = getDbConnection();
    
    //トークンの取得と削除
    $token = isset($_POST["token"]) ? $_POST["token"] : "";
    $session_token = isset($_SESSION["token"]) ? $_SESSION["token"] : "";
    
    //二重登録防止
    if($token != "" && $token == $session_token){
    //テーブルにデータ登録
        $sql = "INSERT INTO contact_info (name,age,gender,question,display_flg,request) 
        VALUES ('$name', '$age', '$gender', '$question','$display_flg','$request')";
        $PDO->query($sql);
    }  
    unset($_SESSION["token"]);
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work_php.css">
    </head>
    <body>
        <?php var_dump($_SESSION); ?>
        <form action="work_index.php" method="POST" class="form-main">
        <h2 class="sub" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="http://localhost:8080/mysql/work_index.php">トップへ戻る</a>
    </body>
</html>