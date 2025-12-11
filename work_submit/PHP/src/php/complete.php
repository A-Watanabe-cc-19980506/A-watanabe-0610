<?php
session_start();

// 直接来た場合は入力画面に戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: php_work.php');
    exit;
}

$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
?>

<html>
  <head>
    <title>お問い合わせ - 完了</title>
      <link rel="stylesheet" href="phpwork.css">
  </head>
  <body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <p><a href="php_work.php#main_form">トップへ戻る</a></p>
  </body>
</html>