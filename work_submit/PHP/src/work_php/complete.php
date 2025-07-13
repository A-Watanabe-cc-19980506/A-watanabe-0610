<?php

// POSTリクエスト以外は入力画面にリダイレクトさせる
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit;
}

?>

<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="../CSS/work_php.css">
</head>

<body>
  <h2 class="content_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="index.php">トップへ戻る</a>
</body>

</html>