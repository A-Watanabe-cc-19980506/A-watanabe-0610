<?php
session_start();

// POST以外でアクセスされたら戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: work.php');
  exit();
}

// CSRFトークンが送られていない・一致せんならエラー
if (
  empty($_POST['csrf_token']) ||
  empty($_SESSION['csrf_token']) ||
  $_POST['csrf_token'] !== $_SESSION['csrf_token']
) {
  die('不正なアクセスです');
}

// トークンは一度使ったら削除するで
unset($_SESSION['csrf_token']);

require_once('db_connect.php');
$sql = 'INSERT INTO contact_info (name, age, gender, question, request, display_flg)
            VALUES (:name, :age, :gender, :question, :request, :display_flg)';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':name', $_POST['name'], PDO::PARAM_STR);
$stmt->bindValue(':age', $_POST['age'], PDO::PARAM_INT);
$stmt->bindValue(':gender',$_POST['gender'], PDO::PARAM_STR);
$stmt->bindValue(':question', $_POST['content'], PDO::PARAM_STR);
$stmt->bindValue(':request',$_POST['request'], PDO::PARAM_STR);
$stmt->bindValue(':display_flg',$_POST['display_flg'], PDO::PARAM_INT);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="work.css">
</head>

<body>
  <h2 class="sub-title thanks-content">
    お問い合わせいただき、誠にありがとうございました。
  </h2>
  <p class="back-top">
    <a href="work.php">トップへ戻る</a>
  </p>
</body>

</html>