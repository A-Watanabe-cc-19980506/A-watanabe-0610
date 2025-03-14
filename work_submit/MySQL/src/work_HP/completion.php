<?php
session_start();

//POST形式以外でアクセスされた時はリダイレクト
if($_SERVER['REQUEST_METHOD']!='POST'){
  header('location:input.php');
  exit;
}

//変数の定義
$name        = $_SESSION['name'];
$age         = $_SESSION['age'];
$gender      = $_SESSION['gender'];
$question     = $_SESSION['content'];
$request     = $_SESSION['request'];
$display_flg = $_SESSION['display_flg'];

//DB接続専用ファイルを読み込む
require_once 'db_connect.php';

//トークンの取得と削除
$token = isset($_POST["token"]) ? $_POST["token"] : "";
$session_token = isset($_SESSION["token"]) ? $_SESSION["token"] : "";
unset($_SESSION["token"]);

//二重登録防止
if($token !== "" && $token == $session_token){
    //テーブルにデータ登録
    $sql = "INSERT INTO contact_info (name,age,gender,question,display_flg,request) 
    VALUES ('$name', '$age', '$gender', '$question','$display_flg','$request')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
};

?>
<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
  <h2 class="section_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="input.php" style="font-family: none;">トップへ戻る</a>
  </body>
</html>