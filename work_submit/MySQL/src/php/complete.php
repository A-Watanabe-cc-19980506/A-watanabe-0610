<?php
session_start();
require_once('db_connect.php'); // DB接続ファイルを読み込む
require_once('functions.php'); // h()関数を読み込む

if (!isset($_SESSION['form_data'])) {
  header('Location: work.php'); // 入力ページに戻す
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php'); //POST以外ならリダイレクト
  exit();
}

session_unset();
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ‐完了</title>
  <link rel="stylesheet" href="submit.css">
</head>

<body>
  <div>
    <h2 class="sub_title2">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
  </div>
</body>

</html>
