<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$data = $_SESSION['old'] ?? [];
unset($_SESSION['old']); 

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="complete.css">
  <title>送信完了</title>
</head>
<body>
  <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="work.php">トップへ戻る</a>
</body>
</html>