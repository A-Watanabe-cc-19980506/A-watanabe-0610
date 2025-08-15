<?php
  session_start();

  // POST以外でのアクセスで入力画面にリダイレクト
  if($_SERVER["REQUEST_METHOD"] != "POST"){
      header('Location: work_main.php'); 
      exit;
  }

  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
  // トークンが一致しなかったら以下失敗
  die('お問い合わせの送信に失敗しました');
  }

  require_once 'work_db.php';

  // セッションのflashメッセージをクリア
  $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
  unset($_SESSION['flash']);

  // 過去のPOSTデータをクリア
  $original = isset($_SESSION['original']) ? $_SESSION['original'] : [];
  unset($_SESSION['original']);

  try{
    $stmt = $pdo ->prepare
    ("INSERT INTO contact_info (name, age, gender, question, request, display_flg)
      VALUES (:name, :age, :gender, :aspiration, :request, :checkbox)");

    $stmt->execute([
      ':name' => $_POST['name'],
      ':age' => $_POST['age'],
      ':gender' => $_POST['gender'],
      ':aspiration' => $_POST['aspiration'],
      ':request' => $_POST['request'],
      ':checkbox' => $_POST['checkbox'],
    ]);

  } catch (PDOException $e) {
    echo "失敗しました: " . $e->getMessage();
    exit;
  }

  session_unset();
  session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>完了画面</title>
    <link rel="stylesheet" href="css/work_completion.css">
    <!--スマホ等の画面読み込み-->
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <p>お問い合わせいただき、誠にありがとうございました。</p>
    <a href="work_main.php">トップへ戻る</a>
  </body>
</html>