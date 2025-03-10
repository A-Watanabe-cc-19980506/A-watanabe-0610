<?php
session_start();
//POST形式以外でアクセスされた時はリダイレクト
if($_SERVER['REQUEST_METHOD']!='POST'){
  header('location:input.php');
  exit;
}
?>
<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
  <h2 class="section_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="input.php" style="font-family: none;">トップへ戻る</a>
  </body>
</html>