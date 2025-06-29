<?php
// セッションの開始
session_start();


//GETアクセス回避
if ($_SERVER['REQUEST_METHOD']!=='POST' || empty($_SESSION['form_data'])) {
    header('Location: work.php');
    exit;
}
$data = $_SESSION['form_data'];

unset($_SESSION['form_data']);
?>

<html>

<head>
    <meta charset='utf-8'>
    <title>問い合わせー完了</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' href="work_2.css" type="text/css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h2 class="sub_title" style="margin: top 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="http://localhost:8080/php/work.php">トップへ戻る</a>
</body>

</html>