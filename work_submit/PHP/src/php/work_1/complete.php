<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: work.php");
    exit;
}
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="complete.css">
    </head>
    <body>
        <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。
        </h2>
        <a href="http://localhost:8080/php/work_1/work.php">トップへ戻る</a>
        <script src="complete.js"></script>
    </body>
</html>