<?php
    session_start();

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        header('Location: work.php');
        exit;
    }
    
    $name = $_SESSION['name'] ?? '';

    session_unset();
    session_destroy();

    require 'db.php';

    $sql = "INSERT INTO contacts (name, age, gender, question, display_flg) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_SESSION['name'],
        $_SESSION['age'],
        $_SESSION['gender'],
        $_SESSION['question'],
        $_SESSION['display_flg']
    ]);
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>完了画面</title>
        <link rel="stylesheet" href="work.css">
    </head>

    <body>
        <h2 class="sub_title thx_text">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>