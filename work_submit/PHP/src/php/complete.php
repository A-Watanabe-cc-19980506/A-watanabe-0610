<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST" ||
    !isset($_POST["_token"]) ||
    $_POST["_token"] !== ($_SESSION["token"] ?? '')) {
    header("Location: work.php");
    exit();
}
$_SESSION = [];
session_destroy();
?>

<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
            <a href="work.php">トップへ戻る</a>
    </body>
 </html>

