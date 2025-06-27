<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !=='POST'){
    header('Location: work.php');
    exit();
}
if (!isset($_POST['form_token']) || $_POST['form_token'] !== $_SESSION['token']) {
    header('Location: work.php');
    exit();
}
session_unset();
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>送信完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div class="inquiry">
            <h2 class="lwf_link_h2 complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
            <a href="work.php">トップに戻る</a>
        </div>
    </body>
    </html>