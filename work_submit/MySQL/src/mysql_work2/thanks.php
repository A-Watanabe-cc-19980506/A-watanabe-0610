<?php
session_start();

// POST以外でアクセスされたら戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
  exit();
}

// CSRFトークンが送られていない・一致せんならエラー
if (
  empty($_POST['csrf_token']) ||
  empty($_SESSION['csrf_token']) ||
  $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
  die('不正なアクセスです');
}

// トークンは一度使ったら削除するで
unset($_SESSION['csrf_token']);

require_once('db_connect.php');
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="work.css">
</head>

<body>
  <h2 class="sub-title" style="margin-top: 50px;">
    お問い合わせいただき、誠にありがとうございました。
  </h2>
  <p class="back-top">
    <a href="work.php">トップへ戻る</a>
  </p>
</body>

</html>