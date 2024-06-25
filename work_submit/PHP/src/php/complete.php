<?php
session_start();
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: index.php");
    exit();
}
session_unset();
session_destroy();
?>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="complete.css">
        <title>お問い合わせ-完了</title>
    </head>
    <body>
        <div class="text_box">
            <h2 class="text">お問い合わせいただき、誠にありがとうございました。</h2>
        </div>
        <a href="index.php">トップへ戻る</a>
    </body>
</html>