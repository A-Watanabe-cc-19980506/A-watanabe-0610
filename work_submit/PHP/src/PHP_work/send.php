<?php
  session_start();

  /*POST以外リダイレクトする*/
  if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $massage = $_POST['massage'];
  }else {
    header('Location: work.php');
    exit();
  }
?>

<html>
    <head>
        <title>お問い合わせ-完了</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link rel="stylesheet" href="confirm.css">
    </head>
    <body>
      <h2>お問い合わせいただき、誠にありがとうございました。</h2>
      <a href="work.php">トップへ戻る</a>
    </body>
</html>
