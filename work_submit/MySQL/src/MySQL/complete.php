<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location:work.php');
    exit;
}
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
    header('Location: work.php');
    exit;
}
require 'connect.php';
$form = $_SESSION['form'];
$display_flg = !empty($form['open']) ? 1:0;
$sql = "INSERT INTO contact_info (name,age,gender,question,display_flg,request)
        VALUES (:name, :age, :gender, :question, :display_flg, :request)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name' => $form['name'],
    ':age' => $form['age'],
    ':gender' => $form['gender'],
    ':question' => $form['inquiry'],
    ':display_flg' => $display_flg,
    ':request' => $form['request'],
]);
unset($_SESSION['form']);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ-完了</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h2 class="thanx">
        お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="work.php" class="topback">トップへ戻る</a>
</body>
</html>