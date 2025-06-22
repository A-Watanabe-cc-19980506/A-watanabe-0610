<?php
session_start();

require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['form'])) {
    header('Location: work.php');
    exit;
}

$form = $_SESSION['form'];

try{
    $stmt = $pdo ->prepare("
    INSERT INTO contact_info (name, age, gender, question, request, display_flg)
    VALUES (:name, :age, :gender, :content, :request, :display_flg)
    ");

    $stmt->execute([
        ':name' => $form['name'],
        ':age' => $form['age'],
        ':gender' => $form['gender'],
        ':content' => $form['content'],
        ':request' => $form['request'],
        ':display_flg' => $form['display_flg'],
    ]);
} catch (PDOException $e) {
    echo "保存に失敗しました: " . $e->getMessage();
    exit;
}


unset($_SESSION['form']);
session_unset();
session_destroy();

?>

<html>

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <!--完了画面-->
    <h2 class="confirm_text">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>