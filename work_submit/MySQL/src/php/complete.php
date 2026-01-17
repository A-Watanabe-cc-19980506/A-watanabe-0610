<?php
session_start();

// 直接来た場合は入力画面に戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && empty($_SESSION['complete'])) {
    header('Location: MySQL_work.php');
    exit;
}

// POST時DB登録処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$requests = $_POST['requests'] ?? '';
$public   = $_POST['public'] ?? 0;

try {
    // PDO接続
    $dsn = 'mysql:host=db;dbname=detabase;charset=utf8mb4';
    $user = 'root';
    $password = 'password';

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // INSERT文
    $sql = "
        INSERT INTO contact_info
        (name, age, gender, question, request, display_flg)
        VALUES
        (:name, :age, :gender, :question, :request, :display_flg)
    ";

    $stmt = $pdo->prepare($sql);

    // 値をセット
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':age', $age, PDO::PARAM_INT);
    $stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindValue(':question', $content);
    $stmt->bindValue(':request', $requests);
    $stmt->bindValue(':display_flg', $public, PDO::PARAM_INT);

    // 実行
    $stmt->execute();

    $_SESSION['complete'] = true;

    header('Location: complete.php');
    exit;

} catch (PDOException $e) {
    echo $e->getMessage();
    exit;
}
}

// 二重送信防止
if (empty($_SESSION['complete'])) {
    header('Location: MySQL_work.php');
    exit;
}

unset($_SESSION['complete']);
?>

<html>
  <head>
    <title>お問い合わせ - 完了</title>
      <link rel="stylesheet" href="phpwork.css">
  </head>
  <body>
    <h2 class="sub_title end_text">お問い合わせいただき、誠にありがとうございました。</h2>
    <p><a href="MySQL_work.php#main_form">トップへ戻る</a></p>
  </body>
</html>