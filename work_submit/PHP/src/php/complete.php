<?php
  session_start();

  if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: work.php');
  }

  unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html>
<head>
  <title>株式会社LWF</title>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="./work.css" />
</head>
<body>
  <div class="center">
    <p class="tha">お問い合わせいただき、誠にありがとうございました。</p>
  </div>
    <p class="between"><a href="./work.php">トップへ戻る</a></p>
</body>
</html>