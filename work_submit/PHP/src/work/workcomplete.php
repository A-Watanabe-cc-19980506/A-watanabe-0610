<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    session_unset();
    session_destroy();
    header("Location: work1.php");
    exit;
}
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work1.css">
    <title>お問い合わせ-完了</title>
</head>

<body>
    <p class="contact-describe">お問い合わせいただき、誠にありがとうございました。</p>
    <a href="work1.php">トップへ戻る</a>
</body>

</html>