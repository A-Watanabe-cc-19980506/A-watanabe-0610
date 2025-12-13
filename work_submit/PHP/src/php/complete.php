<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
}
?>
<html>

<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>

    <a href="index.php">トップへ戻る</a>



</body>

</html>