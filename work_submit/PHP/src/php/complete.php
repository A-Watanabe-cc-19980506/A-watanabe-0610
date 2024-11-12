<?php
    session_start();

    // if (!isset($_SESSION['completed'])) {
        if (empty($_SESSION['form_data'])) {
        header('Location: work.php');
        exit;
    }
    // unset($_SESSION['completed']);
    unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="work.css" />
</head>
<body>
    <div class="center">
        <p>お問い合わせいただき、誠にありがとうございました。</p>
    </div>
        <a href="work.php">トップへ戻る</a>
</body>
</html>