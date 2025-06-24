<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}

unset($_SESSION['_token']);
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <div>
      <h2 class="final_complete">お問い合わせいただき、誠にありがとうございました。</h2>
      <a href="input.php">トップへ戻る</a>
    </div>
  </body>
</html>