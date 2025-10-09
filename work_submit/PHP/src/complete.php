<?php
if (isset($_POST['send']) && $_POST['send']) {
    $mode = 'send';
    $_SESSION = array();
} else {
    $_SESSION = array();
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION = array();
    header("Location: index.php");
    exit;
}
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