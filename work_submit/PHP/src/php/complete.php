<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location:index.php");
    exit;
}
?>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-完了</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="complete.css">
    </head>
    <body>
        <h2 class="text" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="index.php" class="top">トップへ戻る</a>
    </body>
</html>