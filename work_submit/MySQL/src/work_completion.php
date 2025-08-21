<?php
  session_start();

  // POST以外でのアクセスで入力画面にリダイレクト
  if($_SERVER["REQUEST_METHOD"] != "POST"){
      header('Location: work_main.php'); 
      exit;
  }

  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token'] || !isset($_SESSION['form_data'])) {
  // トークンが一致しなかったら以下失敗
  die('お問い合わせの送信に失敗しました');
  }

  require_once 'work_db.php';

  try{
    $stmt = $pdo ->prepare
    ("INSERT INTO contact_info (name, age, gender, question, request, display_flg)
      VALUES (:name, :age, :gender, :question, :request, :display_flg)");

    $stmt->bindValue(':name', $_SESSION['form_data']['name'], PDO::PARAM_STR);
    $stmt->bindValue(':age', $_SESSION['form_data']['age'], PDO::PARAM_INT);
    $stmt->bindValue(':gender', $_SESSION['form_data']['gender'], PDO::PARAM_INT);
    $stmt->bindValue(':question', $_SESSION['form_data']['aspiration'], PDO::PARAM_STR);
    $stmt->bindValue(':request', $_SESSION['form_data']['request'] ?? null, PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', isset($_SESSION['form_data']['checkbox']) && $_SESSION['form_data']['checkbox'] === '1' ? 1 : 0, PDO::PARAM_BOOL);
    $stmt->execute();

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