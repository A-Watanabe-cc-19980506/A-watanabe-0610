<?php
session_start();
require_once "db_connect.php";

// フラグがなければ入力画面に戻す
if (empty($_SESSION['form_completed'])) {
  header('Location: work.php');
  exit;
}

$name = $_SESSION['form']['name'];
$age = $_SESSION['form']['age'];
$gender = $_SESSION['form']['gender'];
$question = $_SESSION['form']['question'];
$display_flg = $_SESSION['form']['display_flg'];
$request = $_SESSION['form']['request'];

  $result = $pdo->prepare("INSERT INTO contact_info ( name, age, gender, question, request, display_flg) VALUES (?, ?, ?, ?, ?, ?)");
  $result->execute([$name, $age, $gender, $question, $request, $display_flg]);



// フラグを削除（再アクセス防止）
unset($_SESSION['form_completed']);

?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href=work.css>
  </head>
  <body>
    <h2 class="thanks">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php" class="top">トップへ戻る</a>
  </body>
</html>