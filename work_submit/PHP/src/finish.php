<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
  exit;
}

if (!isset($_POST['token'], $_SESSION['token']) || $_POST['token'] !== $_SESSION['token']) {
  exit('不正なリクエストです(CSRFトークンが一致しません)');
}

unset($_SESSION['token']);
?>
<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2 class="subtitle">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
  </body>
</html>