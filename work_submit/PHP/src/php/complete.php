<?php
session_start();

// POST以外で来た（直接URL叩いた）
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: index.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="work.css" />
</head>

<body>
  <h2 class="sub_title" style="margin-top: 50px">お問い合わせいただき、誠にありがとうございました。
  </h2>
  <a href="index.php">トップへ戻る</a>
</body>

</html>