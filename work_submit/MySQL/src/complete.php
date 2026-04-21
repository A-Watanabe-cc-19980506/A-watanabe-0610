<?php
session_start();

    if ($_SERVER['REQUEST_METHOD'] !=='POST'){
        header('Location:work.php');
        exit();
    }

    if (!isset($_SESSION['form'])) {
        header("Location: work.php");
        exit();
    }
    $form = $_SESSION['form'];

    if (empty($_SESSION['form'])) {
        header("Location: work.php");
        exit();
    }

    $name = $form['name'];
    $age = $form['age'];
    $gender = $form['gender'];
    $content = $form['content'];
    $request = $form['request'];
    $display_flg = $form['display_flg'] ?? 0;

require 'pdo.php';

$sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
        VALUES (:name, :age, :gender, :question, :request, :display_flg)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name' => $name,
    ':age' => $age,
    ':gender' => $gender,
    ':question' => $content,
    ':request' => $request,
    ':display_flg' => $display_flg
]);

unset($_SESSION['form']);
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
</head>
<body class="base">
    <h2 class="thanks">お問い合わせいただき、誠にありがとうございました。</h2>
    <a class="exit" href="work.php">トップへ戻る</a>
</body>
</html>