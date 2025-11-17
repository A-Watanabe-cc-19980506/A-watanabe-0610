<?php
session_start();


if (!isset($_SESSION['username']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>送信完了</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <h2 class=sub-title style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
</body>
</html>
