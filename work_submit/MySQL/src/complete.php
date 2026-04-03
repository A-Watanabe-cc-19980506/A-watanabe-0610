<?php
session_start();

require_once 'pdo.php'; 


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isset($_GET['success'])) {
    } else {
        header('Location: work.php');
        exit;
    }
} else {

try {
    $name        = $_POST['name'] ?? '';
    $age         = $_POST['age'] ?? 0;
    $gender      = $_POST['gender'] ?? 0;
    $question    = $_POST['content'] ?? '';
    $request     = $_POST['request'] ?? '';
    $display_flg = isset($_POST['display_flg']) ? 1 : 0;

    $sql = "INSERT INTO contact_info
            (name, age, gender, question, display_flg, request)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $dbh->prepare($sql);
    $stmt->execute([
        $name,
        $age,
        $gender,
        $question,
        $display_flg,
        $request
    ]);

    } catch (PDOException $e) {
    error_log($e->getMessage());
    echo "データベース接続に失敗しました";
    exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="complete.css">
</head>
<body>
   <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
   <a href="work.php">トップへ戻る</a>
</body>
</html>