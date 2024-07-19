<?php
session_start();
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: index.php");
    exit();
}
require_once 'pdo.php';
$sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request) VALUES (:name, :age, :gender, :question, :display_flg, :request)";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':name', $_SESSION['name'], PDO::PARAM_STR);
$stmt->bindValue(':age', $_SESSION['age'], PDO::PARAM_INT);
$stmt->bindValue(':gender', $_SESSION['gender'], PDO::PARAM_INT);
$stmt->bindValue(':question', $_SESSION['message'], PDO::PARAM_STR);
$stmt->bindValue(':display_flg', $_SESSION['display_flg'] ? 1 : 0, PDO::PARAM_INT);
$stmt->bindValue(':request', $_SESSION['request'], PDO::PARAM_STR);
$stmt->execute(); 
session_unset();
session_destroy();
?>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="complete.css">
        <title>お問い合わせ-完了</title>
    </head>
    <body>
        <div class="text_box">
            <h2 class="text">お問い合わせいただき、誠にありがとうございました。</h2>
        </div>
        <a href="index.php">トップへ戻る</a>
    </body>
</html>