<?php
//ゲットメソッドで開いた時の処理
  if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: index.php"); 
    session_destroy();
  }
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="complete.css">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <div class="complete">
            <p>お問い合わせいただき、誠にありがとうございました。</p>
        </div>
        <div class="start">
            <a href="index.php">トップへ戻る</a>
        </div>
    </body>
</html>