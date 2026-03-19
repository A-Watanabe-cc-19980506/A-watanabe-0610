<?php
session_start();
require_once 'db_connect.php';

// 1. セッションから値を取得
$name        = $_SESSION['name'] ?? '';
$age         = (int)($_SESSION['age'] ?? 0);
$gender      = (int)($_SESSION['gender'] ?? 0);
$question    = $_SESSION['content'] ?? '';
$request     = $_SESSION['request'] ?? '';
$display_flg = (int)($_SESSION['display_flg'] ?? 0);

if (!empty($name) && $display_flg === 1 && isset($pdo)) {
    try {
        $sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request) 
            VALUES (:name, :age, :gender, :question, :display_flg, :request)";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindValue(':name',        $name,        PDO::PARAM_STR);
    $stmt->bindValue(':age',         (int)$age,    PDO::PARAM_INT);
    $stmt->bindValue(':gender',      (int)$gender, PDO::PARAM_INT);
    $stmt->bindValue(':question',    $question,    PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_INT);
    $stmt->bindValue(':request',     $request,     PDO::PARAM_STR);
    
    $stmt->execute();

    }catch (PDOException $e) {
        // エラーが発生した場合はメッセージを表示して停止
        exit("データベース保存エラー: " . $e->getMessage());
    }
}

$_SESSION = array(); // 全てのセッション変数をクリア
session_destroy();   // セッション自体を破棄

if (!($_SERVER["REQUEST_METHOD"] == "POST")) {
    header('Location:./index.php');
    exit();
}

?>
<html>

<head>
    <title>お問い合わせ完了</title>
    <link rel="stylesheet" href="work3.css">
</head>

<body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
</body>

</html>