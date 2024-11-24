<?php
session_start();

if (!isset($_SESSION['submitted']) || $_SESSION['submitted'] !== true) {
  header("Location: work.php");
  exit;
}
$_SESSION['submitted'] = "";
?>

<html>
  <head>
        <meta charset="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="./work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div>
        <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>

        <a href="./work.php">トップへ戻る</a>
    </div>
  </body>
</html>
