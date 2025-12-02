<?php
 if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
      header('Location: work.php');
      exit;
  }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sss">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>