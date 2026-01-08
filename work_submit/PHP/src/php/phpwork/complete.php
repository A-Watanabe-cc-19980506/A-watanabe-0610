<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ../phpwork/php_work.php');
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="../phpwork/php_work.css">
</head>
<body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="../phpwork/php_work.php" class="back_link">トップへ戻る</a>
</body>
</html>
