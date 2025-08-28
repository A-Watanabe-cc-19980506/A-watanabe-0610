<?php
//セッションを開始
session_start();

// POST以外でのアクセスで入力画面にリダイレクト
if ($_SERVER["REQUEST_METHOD"] != "POST") {
  header('Location: form.php');
  exit;
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
  exit('お問い合わせの送信に失敗しました');
}

// flash
$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);

// original
$original = $_SESSION['original'] ?? [];
unset($_SESSION['original']);
?>

<!DOCTYPE html>
<html lang='ja'>

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link href="work.css" rel="stylesheet">
</head>

<body>
  <h2 class="complete_title">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="form.php">トップへ戻る</a>
</body>

</html>