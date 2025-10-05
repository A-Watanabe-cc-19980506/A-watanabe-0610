<!-- submit.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$content = $_POST["content"];
// ここでメール送信やDB登録処理を行う
// mail() や PDO で保存など
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ-完了</title>
</head>

<body>
    <h2 class="sub_title" style="margin-top:50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
</body>

</html>