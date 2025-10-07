<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

require_once 'db.php';

$form = $_SESSION['form'];

try {
    $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
            VALUES (:name, :age, :gender, :question, :request, :display_flg)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $form['name'], PDO::PARAM_STR);
    $stmt->bindValue(':age', $form['age'], PDO::PARAM_INT);
    $stmt->bindValue(':gender', $form['gender'], PDO::PARAM_INT);
    $stmt->bindValue(':question', $form['message'], PDO::PARAM_STR);
    $stmt->bindValue(':request', $form['request'] ?? null, PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', isset($form['display_flg']) && $form['display_flg'] === '1' ? 1 : 0, PDO::PARAM_BOOL);
    $stmt->execute();
    $pdo = null;
    unset($_SESSION['form'], $_SESSION['errors'], $_SESSION['old']);
} catch (PDOException $e) {
    header('Location: work.php#contact');
    exit;
}


?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php" class="sub_link">トップへ戻る</a>
</body>

</html>