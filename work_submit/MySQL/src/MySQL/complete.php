<?php
require_once 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: work.php");
    exit;
}

if (!isset($_SESSION['form_data'])) {
    header("Location: work.php");
    exit;
}

$data = $_SESSION['form_data'];
$name = $data['name'];
$age = $data['age'];
$age_label = $data['age_label'];
$gender_label = $data['gender_label'];
$content = $data['content'];
$display_flg = $data['display_flg'] ?? 1;


try {
    $pdo = connect();
    $sql = "INSERT INTO contact_info (name, age, gender, content, display_flg) 
            VALUES (:name, :age, :gender, :content, :display_flg)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':age' => $age_label,
        ':gender' => $gender_label,
        ':content' => $content,
        ':display_flg' => $display_flg
    ]);
} catch (PDOException $e) {
    echo "登録に失敗しました: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit;
} finally {
    $pdo = null;
}

unset($_SESSION['form_data']);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問合せ完了</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a><br>
</body>
</html>

