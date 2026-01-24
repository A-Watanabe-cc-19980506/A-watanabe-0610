<?php
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $redirect_url = 'work_1.php';
  header("Location: $redirect_url");
  exit;
}

require_once 'db_connect.php';

$name = $_SESSION['form']['name'];
$age = $_SESSION['form']['age'];
$gender = $_SESSION['form']['gender'];
$question = $_SESSION['form']['content'];
$request = $_SESSION['form']['request'];
$display_flg = $_SESSION['form']['display_flg'];

$sql = "
INSERT INTO contact_info
(name, age, gender, question, display_flg, request)
VALUES
(:name, :age, :gender, :question, :display_flg, :request)
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name'        => $name,
    ':age'         => $age,
    ':gender'      => $gender,
    ':question'    => $question,
    ':display_flg' => $display_flg,
    ':request'     => $request,
]);

$_SESSION['form'] = [];

// $name = $_POST['name'] ?? '';
// $age = $_POST['age'] ?? '';
// $gender = $_POST['gender'] ?? '';
// $content = $_POST['content'] ?? '';
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
      <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <p><a href="work_1.php#main">トップへ戻る</a></p>
  </body>
</html>
