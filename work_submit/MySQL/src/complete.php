<?php

session_start();
session_regenerate_id(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}

if (!isset($_POST['_token'], $_SESSION['_token']) || $_POST['_token'] !== $_SESSION['_token']) {
    die('不正なアクセスです');
}

unset($_SESSION['_token']);

require_once 'pdo_connect.php';

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '' ;
if ($age === '') {
    $age = 0;  
} else {
    $age = (int)$age; 
}
$gender = $_POST['gender'] ?? '';
if ($gender === '') {
    $gender = 0; 
} else {
    $gender = (int)$gender;
}
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? 1 : 0;


$stmt = $pdo->prepare('
    INSERT INTO contact_info (name, age, gender, question, request, display_flg)
    VALUES (:name, :age, :gender, :question, :request, :display_flg)
');
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':age', $age, PDO::PARAM_INT);
$stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
$stmt->bindValue(':question', $content, PDO::PARAM_STR);
$stmt->bindValue(':request', $request, PDO::PARAM_STR);
$stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_INT);

$stmt->execute(); 
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ - 完了</title>
  <link rel="stylesheet" href="work.css">
</head>
<body>
  <div>
    <h2 class="final_complete">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="input.php">トップへ戻る</a>
  </div>
</body>
</html>