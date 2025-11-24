<?php
 if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
      header('Location: work.php');
      exit;
  }

 $name = $_POST['name'] ?? '';
 $age = $_POST['age'] ?? '';
 $gender = $_POST['gender'] ?? '';
 $contact_body = $_POST['contact_body'] ?? '';

?>

<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sss">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>