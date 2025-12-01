<?php
session_start();
$done = $_POST['done'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="complete.css">
  <title>お問い合わせ完了</title>
</head>

<body>
  <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="work.php">トップへ戻る</a>
</body>

</html>