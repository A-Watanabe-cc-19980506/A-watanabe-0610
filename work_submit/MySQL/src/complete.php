<?php
session_start();
require_once 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_SESSION['form'])){
        header('Location: work.php');
        exit;
    }

    $genderList = [
        '男性' => 1,
        '女性' => 2
    ];

    $form = $_SESSION['form'];

    $gender = $genderList[$form['gender']] ?? null;

    $sql = 'INSERT INTO contact_info (name, age, gender, contact_body, public_ok, request)
            VALUES (:name, :age, :gender, :contact_body, :public_ok, :request)';

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':name', $form['name']);
    $stmt->bindValue(':age', $form['age']);
    $stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindValue(':contact_body', $form['contact_body']);
    $stmt->bindValue(':public_ok', $form['public_ok']);
    $stmt->bindValue(':request', $form['request']);

    $stmt->execute();

    unset($_SESSION['form']);

    $_SESSION['completed'] = true;
    
    header('Location: complete.php');
    exit;
}

if (empty($_SESSION['completed'])) {
    header('Location: work.php');
    exit;
}

unset($_SESSION['completed']);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sss">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>