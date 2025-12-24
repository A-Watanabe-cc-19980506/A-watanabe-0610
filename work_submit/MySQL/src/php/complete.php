<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$data = $_SESSION['contact'] ?? null;
if (!$data) {
    header('Location: index.php');
    exit;
}

$name        = $data['name'];
$age         = (int)$data['age'];
$gender      = (int)$data['gender'];
$content     = $data['question'];
$request     = $data['request'];
$display_flg = (int)$data['display_flg'];



$age = (int)$age;
$gender = (int)$gender;
$display_flg = (int)$display_flg;

require 'db_connect.php';

$sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request)
        VALUES (?, ?, ?, ?, ?, ?)";

$sth = $pdo->prepare($sql);

$sth->bindValue(1, $name,        PDO::PARAM_STR);
$sth->bindValue(2, $age,         PDO::PARAM_INT);
$sth->bindValue(3, $gender,      PDO::PARAM_INT);
$sth->bindValue(4, $content,     PDO::PARAM_STR);
$sth->bindValue(5, $display_flg, PDO::PARAM_INT);
$sth->bindValue(6, $request,     PDO::PARAM_STR);

try {
    $sth->execute();
} catch (PDOException $e) {
    echo "SQLエラー：" . $e->getMessage();
    exit;
}

$_SESSION = [];
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="work.css" />
</head>

<body>
  <h2 class="sub_title" style="margin-top: 50px">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="index.php">トップへ戻る</a>
</body>

</html>
