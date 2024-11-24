<?php
session_start();
// POST以外でアクセスすると入力画面へ戻る
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('Location: ./index.php');
    exit();
}

// DB接続
require "db_connect.php";

$sql = "INSERT INTO contact_info (name,age,gender,question,display_flg,request) VALUES (:name, :age, :gender, :question, :display_flg, :request)";
$stmt = $pdo->prepare($sql);

$stmt -> bindValue(':name',$_POST['name'],PDO::PARAM_STR);
$stmt -> bindValue(':age',$_POST['age'],PDO::PARAM_INT);
$stmt -> bindValue(':gender',$_POST['gender'],PDO::PARAM_INT);
$stmt -> bindValue(':question',$_POST['question'],PDO::PARAM_STR);
$stmt -> bindValue(':display_flg',$_POST['display_flg'] ? 1 : 0,PDO::PARAM_INT);
$stmt -> bindValue(':request',$_POST['request'],PDO::PARAM_STR);

$stmt->execute();
?>

<html>
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="./css/confirm_thanks.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <p class="thanks_msg"><b>お問い合わせいただき、誠にありがとうございました。</b></p>
        <a href="index.php">トップへ戻る</a>
    </body>
</html>