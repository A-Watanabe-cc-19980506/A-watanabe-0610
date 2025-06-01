<?php
session_start();

// フラグがなければ入力画面に戻す
if (empty($_SESSION['form_completed'])) {
  header('Location: work.php');
  exit;
}

$servername = "mysql-db-1";
$username = "user";
$password = "password";
$dbname = "database";

// ba-dannpuでここまで内容は来てる

$name = $_SESSION['form']['name'];
$age = $_SESSION['form']['age'];
$gender = $_SESSION['form']['gender'];
$question = $_SESSION['form']['question'];
$display_flg = $_SESSION['form']['display_flg'];
$request = $_SESSION['form']['request'];


var_dump($name);
var_dump($age);
var_dump($_SESSION);
$conn = new mysqli($servername, $username, $password, $dbname);
if (!$conn->connect_error) {
  $result = $conn->prepare("INSERT INTO contact_info ( name, age, gender, question, request, display_flg) VALUES (?, ?, ?, ?, ?, ?)");
  if ($result) {
    $result->bind_param("sssssi", $name, $age, $gender, $question, $request, $display_flg);
    $result->execute();
    $result->close();
  }
}

$conn->close();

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