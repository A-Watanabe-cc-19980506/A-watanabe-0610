<?php
session_start();

// フラグがなければ入力画面に戻す
if (empty($_SESSION['form_completed'])) {
  header('Location: work.php');
  exit;
}

// フラグを削除（再アクセス防止）
unset($_SESSION['form_completed']);
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href=work.css>
  </head>
  <body>
    <h2 class="thanks" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php" class="top">トップへ戻る</a>
  </body>
</html>