<?php
session_start();

// 直接来た場合は入力画面に戻す
if (empty($_SESSION['contact'])) {
    header('Location: MySQL_work.php');
    exit;
}

$contact = $_SESSION['contact'];

$name     = $contact['name'];
$age      = $contact['age'];
$gender   = $contact['gender'];
$content  = $contact['content'];
$requests = $contact['requests'];
$public   = $contact['public'];

require_once '../connection.php';

try {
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

    unset($_SESSION['contact']);
    $_SESSION['complete'] = true;

} catch (PDOException $e) {
    echo $e->getMessage();
    exit;
}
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