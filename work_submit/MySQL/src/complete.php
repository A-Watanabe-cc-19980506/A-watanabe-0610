<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$pdo = new PDO('mysql:host=db;dbname=database;charset=utf8mb4', 'user', 'password');

$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$question = $_POST['content'];
$request = $_POST['request'];
$display_flg = isset($_POST['display_flg']) ? 1 : 0;

$sql = "INSERT INTO contact_info
        (name, age, gender, question, display_flg, request)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $name,
    $age,
    $gender,
    $question,
    $display_flg,
    $request
]);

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