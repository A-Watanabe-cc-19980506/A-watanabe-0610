<?php
session_start();

if($_SERVER["REQUEST_METHOD"] !=="POST"){
  header("Location:index.php");
  exit;
}


// データベース読み込み
require_once 'db.php';

// 保存
$form = $_SESSION['form'];

try{
  $stmt = $pdo ->prepare
  ("INSERT INTO contact_info (name, age, gender, question, request, display_flg)
    VALUES (:name, :age, :gender, :question, :request, :display_flg)");

  $stmt->bindValue(':name', $form['name'], PDO::PARAM_STR);
  $stmt->bindValue(':age', $form['age'], PDO::PARAM_INT);
  $stmt->bindValue(':gender', $form['gender'], PDO::PARAM_INT);
  $stmt->bindValue(':question', $form['message'], PDO::PARAM_STR);
  $stmt->bindValue(':request', $form['request'] ?? null, PDO::PARAM_STR);
  $stmt->bindValue(':display_flg', isset($form['display_flg']) && $form['display_flg'] === '1' ? 1 : 0, PDO::PARAM_BOOL);
  $stmt->execute();
} catch (PDOException $e) {
  echo "レコード登録に失敗: " . $e->getMessage();
  exit;
}

// セッションの値をクリア
unset($_SESSION['form']);
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="complete.css">
    <title>送信完了</title>
  </head>
  <body>
    <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
  </body>
</html>