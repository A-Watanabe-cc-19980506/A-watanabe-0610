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

$name = $_SESSION['form']['name'];
$age = $_SESSION['form']['age'];
$gender = $_SESSION['form']['gender'];
$question = $_SESSION['form']['question'];
$display_flg = $_SESSION['form']['display_flg'];
$request = $_SESSION['form']['request'];

try {
  $conn = new PDO('mysql:host=mysql-db-1;dbname=database;charset=utf8', 'user', 'password',[
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  ]);

  $result = $conn->prepare("INSERT INTO contact_info ( name, age, gender, question, request, display_flg) VALUES (?, ?, ?, ?, ?, ?)");
  $result->execute([$name, $age, $gender, $question, $request, $display_flg]);

}catch (PDOException $e) {
    echo "エラー: " . $e->getMessage();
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
    <h2 class="thanks">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php" class="top">トップへ戻る</a>
  </body>
</html>