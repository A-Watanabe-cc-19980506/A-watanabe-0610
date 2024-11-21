<?php
session_start();
// post以外だと入力画面に戻す
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $inquery = $_POST["inquery"];
}else{
    header("Location: work.php");
    exit();
}
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="php_work.css">
    </head>
    <body>
        <h2 class="thanks_coment" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="http://localhost:8080/php/work.php">トップへ戻る</a>
    </body>
</html>