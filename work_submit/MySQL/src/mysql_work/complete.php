<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: php_work.php');
  exit;
}

$data = $_SESSION['form'] ?? null;
if (!$data) {
  header('Location: php_work.php');
  exit;
}

$displayFlg = isset($data['display_flg']) ? $data['display_flg'] : 0;

$sql = "
INSERT INTO content_info
(name, age, gender, question, display_flg, request)
VALUES (?, ?, ?, ?, ?, ?)
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  $data['name'],
  $data['age'],
  $data['gender'],
  $data['content'],
  $displayFlg,
  $data['request'],
]);

unset($_SESSION['form']);
?>
<!DOCTYPE html>
<html>
<head>
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="php_work.css">
</head>
<body>
<<<<<<< HEAD
  <h2 class="sub_title">
=======
  <h2 class="sub_title" style="margin-top: 50px;">
>>>>>>> submit/20251112/S_Manaka/parent
    お問い合わせいただき、誠にありがとうございました。
  </h2>
  <a href="php_work.php" class="back_link">トップへ戻る</a>
</body>
</html>
