<?php
session_start();
$data = $_SESSION['data'];
unset($_SESSION['data']);
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('Location: work.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sub_title font_set" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>