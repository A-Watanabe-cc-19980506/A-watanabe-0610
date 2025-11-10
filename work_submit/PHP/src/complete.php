<?php
session_start();

if($_SERVER["REQUEST_METHOD"] !=="POST"){
  header("Location:index.php");
  exit;
}

unset($_SESSION["old"]);
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
     <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="complete.css">
    <title>送信完了</title>
  </head>
  <body>
    <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
  </body>
</html>