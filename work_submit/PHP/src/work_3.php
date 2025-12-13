<?php
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $redirect_url = 'work_1.php';
    header('Location: $redirect_url');
    exit;
}

$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
      <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <p><a href="work_1.php#main">トップへ戻る</a></p>
  </body>
</html>
