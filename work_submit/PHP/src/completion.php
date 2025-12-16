<?php
session_start();

// confirm.phpからのPOST以外で直接アクセスされたら戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#select_3');
    exit;
}

// セッション初期化
unset($_SESSION['csrf_token']);
unset($_SESSION['flash']);
unset($_SESSION['original']);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <h2 class="heading" style="margin-top: 50px;">
        お問い合わせいただき、誠にありがとうございました。
    </h2>

    <a href="index.php#global_nav">トップへ戻る</a>
</body>

</html>