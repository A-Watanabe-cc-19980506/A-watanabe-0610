<?php
session_start();

// POSTでなければトップに戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
  exit;
}

// セッションからフォームデータを取得
if (!isset($_SESSION['form_data'])) {
  header('Location: work.php');
  exit;
}

$data = $_SESSION['form_data'];

// DB接続
require_once 'db_connect.php';
$pdo = db_connect();

try {
  $sql = "INSERT INTO contact_info 
            (name, age, gender, question, display_flg, request)
            VALUES (:name, :age, :gender, :question, :display_flg, :request)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    ':name'        => $data['name'],
    ':age'         => $data['age'],
    ':gender'      => $data['gender'],
    ':question'    => $data['message'],
    ':display_flg' => $data['display_flg'],
    ':request'     => $data['request']
  ]);
} catch (PDOException $e) {
  echo "データベースエラー: " . htmlspecialchars($e->getMessage());
  exit;
}

// セッションデータを削除
unset($_SESSION['form_data']);
unset($_SESSION['old']);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="complete.css">
  <title>お問い合わせ完了</title>
</head>

<body>
  <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
  <a href="work.php">トップへ戻る</a>
</body>

</html>