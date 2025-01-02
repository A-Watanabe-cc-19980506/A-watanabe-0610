<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}
?>

<html>
  <head>
    <title>お問い合わせ-完了work</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="complete.css" />
    <meta
      name="viewport"
      content="width=device-width,initial-scale=1.0,minimum-scale=1.0"
    />
  </head>
  <body>
    <h2 class="complete-title" style="margin-top: 50px">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
  </body>
</html>
