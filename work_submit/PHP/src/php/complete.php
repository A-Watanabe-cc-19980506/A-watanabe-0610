<?php
    session_start();

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        header('Location: work.php');
     }

    unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="./work.css" />
</head>
<body>
    <div class="center">
        <p class="tha">お問い合わせいただき、誠にありがとうございました。</p>
    </div>
        <a href="./work.php"><p class="between">トップへ戻る</p></a>
</body>
</html>