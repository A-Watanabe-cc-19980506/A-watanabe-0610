<?php
session_start();

//入力内容とエラーメッセージを削除
$_SESSION = [];
session_unset();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php');
    exit();
}
?>

<html>

<head>
    <meta charset="utf-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="../CSS/complete.css">
</head>

<body>
    <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>
