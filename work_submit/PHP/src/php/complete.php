<?php
session_start();

if (!isset($_SESSION['form_data'])) {
  header('Location: work.php'); // 入力ページに戻す
  exit;
}

if (!isset($_SESSION['can_access_confirmation'])) {
  header('Location: work.php'); //フラグがなければ入力ページへ
  exit();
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
