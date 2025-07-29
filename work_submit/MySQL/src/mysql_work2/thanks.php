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

$dsn = 'mysql:host=db;dbname=my_form_db;charset=utf8mb4';
$user = 'user';
$password = 'password';

try {
  $pdo = new PDO($dsn, $user, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // 保存
  $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
            VALUES (:name, :age, :gender, :question, :request, :display_flg)";
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':name', $_POST['name'], PDO::PARAM_STR);
  $stmt->bindValue(':age', $_POST['age'], PDO::PARAM_INT);
  $stmt->bindValue(':gender', $_POST['gender'], PDO::PARAM_INT);
  $stmt->bindValue(':question', $_POST['content'], PDO::PARAM_STR);
  $stmt->bindValue(':request', $_POST['request'], PDO::PARAM_STR);
  $stmt->bindValue(':display_flg', $_POST['display_flg'], PDO::PARAM_INT);
  $stmt->execute();
} catch (PDOException $e) {
  echo 'エラー: ' . $e->getMessage();
  exit;
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="work.css">
</head>

<body>
  <h2 class="sub-title" style="margin-top: 50px;">
    お問い合わせいただき、誠にありがとうございました。
  </h2>
  <p class="back-top">
    <a href="work.php">トップへ戻る</a>
  </p>
</body>

</html>