<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location:http://localhost:8080/work.php?id=#section3");
}
?>
<html>

<head>
    <title>お問い合わせ完了</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <h2 class="sub-title font-serif" style="margin-top:50px;">
        お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>
<?php
session_destroy();
?>