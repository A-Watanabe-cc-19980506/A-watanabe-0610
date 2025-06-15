<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location:index.php");
    exit;
}
require '../db_connect.php';

$name = $_SESSION['name'] ?? '';
$age = $_SESSION['age'] ?? '';
$gender = $_SESSION['gender'] ?? '';
$request = $_SESSION['request'] ?? '';
$message = $_SESSION['message'] ?? '';
$publish = $_SESSION['publish'] ??false;

$sql = 'INSERT INTO inquiries(name, age, gender, message, request, publish) VALUES(?,?,?,?,?,?)';
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $age,
        $gender,
        $message,
        $request,
        $publish
    ]);    
    
    session_unset(); 
    session_destroy();

} catch (PDOException $e) {
    echo "<h1>データベースエラーが発生しました。</h1>";
    echo "<p>データ保存中に問題が発生しました。</p>";
    echo "<p><strong>エラーメッセージ:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>エラーコード:</strong> " . htmlspecialchars($e->getCode()) . "</p>";
    // $stmt がセットされていればより詳細なエラー情報も表示
    if (isset($stmt) && $stmt instanceof PDOStatement) {
        echo "<p>SQLステート: " . htmlspecialchars($stmt->errorCode()) . "</p>";
        echo "<p>エラー詳細:</p><pre>";
        print_r($stmt->errorInfo());
        echo "</pre>";
    }
    exit;
}
?>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-完了</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="complete.css">
    </head>
    <body>
        <h2 class="text" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="index.php" class="top">トップへ戻る</a>
    </body>
</html>