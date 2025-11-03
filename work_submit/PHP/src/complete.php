<?php
session_start();
if (!isset($_SESSION['form'])) {
    header("Location: index.php");
    exit;
}
if ($_SESSION['token'] !== $_POST['token']) {
    unset($_SESSION['form']);
    unset($_SESSION['errors']);
    unset($_SESSION['old']);
    exit;
}

// ここでメール送信処理やDB保存可能
$form = $_SESSION['form'];
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ完了</title>
</head>

<body>
    <!--完了画面-->
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2><br>
    <a href="index.php">トップへ戻る</a>
    <script src="work.js"></script>
</body>

</html>