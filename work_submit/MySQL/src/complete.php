<?php
session_start();
require_once 'db_connect.php'; 


if (!isset($_SESSION['username']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['username'];
$age      = $_SESSION['age'];
$gender   = $_SESSION['gender'];
$content  = $_SESSION['content'];
$request  = $_SESSION['request'] ?? '';
$display_flg = $_SESSION['display'] ?? 0;


try {
    $sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request)
            VALUES (:name, :age, :gender, :question, :display_flg, :request)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $username, PDO::PARAM_STR);
    $stmt->bindValue(':age', $age, PDO::PARAM_INT);
    $stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindValue(':question', $content, PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_BOOL);
    $stmt->bindValue(':request', $request, PDO::PARAM_STR);
    $stmt->execute();
    } 
    catch (PDOException $e) {
    echo "データベース保存エラー: " . $e->getMessage();
    exit;
}

session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>送信完了</title>
    <link rel="stylesheet" href="work.css">

</head>
<body>
    <h2 class="complete-sub-title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
</body>
</html>
