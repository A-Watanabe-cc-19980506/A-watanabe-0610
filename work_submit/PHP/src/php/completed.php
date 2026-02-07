<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php#section03');
        exit;
    }

    if (empty($_SESSION['form'])) {
        header('Location: index.php#section03');
        exit;
    }

    unset($_SESSION['form']);
    unset($_SESSION['errors']);
    session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="completed.css">
    <title>お問い合わせ-完了</title>
</head>
<body>
    <p>お問い合わせいただき、誠にありがとうございました。</p>
    <a href="index.php">トップへ戻る</a>
</body>