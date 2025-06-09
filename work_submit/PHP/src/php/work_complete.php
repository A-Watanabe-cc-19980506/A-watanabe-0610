<?php
session_start();
session_unset();
session_destroy();
?>

<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <!--完了画面-->
        <h2 class="confirm_text">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>
       