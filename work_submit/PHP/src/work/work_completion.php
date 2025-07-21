<?php
    // POST以外でのアクセスで入力画面にリダイレクト
    if($_SERVER["REQUEST_METHOD"] != "POST"){
        header('Location: work_main.php'); 
        exit;
    }
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>完了画面</title>
    <style>
        p{
            margin-top: 90px;
            margin-bottom: 20px;
            text-align: center;
            font-family: serif;
            font-weight: bold;
            font-size: 24px;
        }
    </style>
  </head>
  <body>
    <p>お問い合わせいただき、誠にありがとうございました。</p>
    <a href="work_main.php#inquiry_title">トップへ戻る</a>
  </body>
</html>