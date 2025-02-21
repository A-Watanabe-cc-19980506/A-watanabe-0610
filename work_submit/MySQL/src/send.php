<?php
  session_start();

  //POST以外リダイレクトする
  if(!($_SERVER['REQUEST_METHOD'] === 'POST')){
    header('Location: work.php');
    exit();
  }

  //DBに接続
  if($_SESSION){
    require_once "db_connection.php";
  
    $name = $_SESSION['name'];
    $age = $_SESSION['age'];
    $gender = $_SESSION['gender'];
    $question = $_SESSION['question'];
    $flg = $_SESSION['flg'];
    $request = $_SESSION['request'];

    $stmt = $pdo->prepare("INSERT INTO contact_info(
      name, age, gender,question,display_flg,request
    )VALUES(
      :name, :age, :gender,:question,:display_flg,:request
    )");
    $params = array (
      ':name' => $name, 
      ':age' => $age, 
      ':gender' => $gender, 
      ':question' => $message, 
      ':display_flg' => $flg, 
      ':request' => $request,
    );
    $stmt->execute($params);
    session_destroy();
  }
?>
<!DOCTYPE html>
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
