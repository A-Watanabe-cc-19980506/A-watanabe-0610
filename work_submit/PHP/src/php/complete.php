<?php
session_start();
if($_SERVER["REQUEST_METHOD"]!=="POST"){
    header("Location: work.php");
    exit;
}
$_session=array();
session_destroy();
?>



<!DOCTYPE html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel =stylesheet href = complete.css>
    </head>
    <body>
        <form id=main_form method=post action= work.php></form>
        <h2 class=sub_title style =margin-top: 50px>お問い合わせ頂き、誠にありがとうございました。</h2>
        <a href = work.php>トップへ戻る</a>
    </body>
</html>
