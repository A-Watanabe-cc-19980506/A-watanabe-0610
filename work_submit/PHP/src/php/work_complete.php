<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submitted']) || !isset($_SESSION['form'])) {
    header('Location: work.php');
    exit;
}

$form = $_SESSION['form'];

unset($_SESSION['form']);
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
       