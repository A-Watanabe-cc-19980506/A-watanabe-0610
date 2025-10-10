<?php
session_start();
require_once 'db.php';

// POST以外でのアクセスで入力画面にリダイレクト
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: form.php');
    exit;
}

// CSRFトークンチェック
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    exit('お問い合わせの送信に失敗しました');
}
unset($_SESSION['csrf_token']);

// 入力データをセッションから取得
$form_data = $_SESSION['original'] ?? null;
if (!$form_data) {
    exit('入力データが見つかりません');
}
try {
    $sql = "INSERT INTO contact_info 
        (name, age, gender, question, request, display_flg) 
        VALUES (:name, :age, :gender, :question, :request, :display_flg)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $form_data['name'], PDO::PARAM_STR);
    $stmt->bindValue(':age', (int)$form_data['age'], PDO::PARAM_INT);
    $stmt->bindValue(':gender', (int)$form_data['gender'], PDO::PARAM_INT);
    $stmt->bindValue(':question', $form_data['question'], PDO::PARAM_STR);
    $stmt->bindValue(':request', $form_data['request'] ?? null, PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', (int)($form_data['display_flg'] ?? 1), PDO::PARAM_INT);

    $stmt->execute();

    $pdo = null;

// 登録後のデータを破棄
unset($_SESSION['original']);
} catch (PDOException $e) {
    exit('データベースエラー: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
}

?>

<!DOCTYPE html>
<html lang='ja'>

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ-完了</title>
    <link href="work.css" rel="stylesheet">
</head>

<body>
    <h2 class="complete_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="form.php">トップへ戻る</a>
</body>

</html>