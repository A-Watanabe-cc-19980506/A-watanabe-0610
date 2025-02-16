<?php
  session_start();
  $allowed_method = 'POST';
  $_request_method = $_SERVER['REQUEST_METHOD'];
  if ($allowed_method != $_request_method) {
    header('Location:work.php#form-jump');
    exit();
  }
 ?>
<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <div class="complete-message">
      お問い合わせいただき、誠にありがとうございました。
    </div>
    <a href="work.php" class="back-work">トップへ戻る</a>
  </body>
</html>