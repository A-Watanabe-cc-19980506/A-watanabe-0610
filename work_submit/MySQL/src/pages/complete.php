<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location:./top.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="../css/complete.css">
</head>
<body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="./top.php">トップへ戻る</a>
</body>
</html>