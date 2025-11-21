<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('不正なアクセスです');
}
if (!isset($_SESSION['validated_form'])) {
    die('フォームデータが見つかりません');
}
$data_to_save = $_SESSION['validated_form'];
$name    = $data_to_save['name'];
$age     = $data_to_save['age'];
$gender  = $data_to_save['gender'];
$content = $data_to_save['content'];
unset($_SESSION['validated_form']);
unset($_SESSION['csrf_token']);
unset($_SESSION['form']); 
?>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet"href="work.css">
  </head>
  <body>
    <h2 class="sub-title">
      お問い合わせいただき、誠にありがとうございました。
    </h2>
    <p class="back-top">
      <a href="work.php">トップへ戻る</a>
    </p>
  </body>
</html>