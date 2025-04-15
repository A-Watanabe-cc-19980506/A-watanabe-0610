<?php
session_start();

if($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: work.php");
    exit();
}

if(!isset($_SESSION["form"])) {
    header("Location: work.php");
    exit();
}

unset($_SESSION["form"]);
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
        </head>
    <body>
        <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠に
            ありがとうございました。</h2>
            <a href="work.php">トップへ戻る</a>
            </body>
            </html>
