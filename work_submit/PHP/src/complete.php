<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$name    = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$age     = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
$gender  = htmlspecialchars($_POST['gender'], ENT_QUOTES, 'UTF-8');
$content = htmlspecialchars($_POST['content'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="complete.css">
</head>
<body>
   <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
   <a href="work.php">トップへ戻る</a>
</body>
</html>
