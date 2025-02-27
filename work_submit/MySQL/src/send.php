<?php
  session_start();

  //POST以外リダイレクトする
  if(!($_SERVER['REQUEST_METHOD'] === 'POST')){
    header('Location: work.php');
    exit();
  }

  //DBに接続
  if (!empty($_SESSION['name']) && !empty($_SESSION['message'])){
    require_once "db_connection.php";
  
    $name = $_SESSION['name'];
    $age = intval($_SESSION['age']);
    $gender = intval($_SESSION['gender']);
    $message = $_SESSION['message'];
    $flg = isset($_SESSION['flg']) ? intval($_SESSION['flg']) : 0;
    $request = $_SESSION['request'];

    //SQL準備
    $stmt = $pdo->prepare("INSERT INTO contact_info(
      name, age, gender,question,display_flg,request
    )VALUES(
      :name, :age, :gender,:question,:display_flg,:request
    )");
    
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindParam(':question', $message, PDO::PARAM_STR);
    $stmt->bindParam(':display_flg', $flg, PDO::PARAM_INT);
    $stmt->bindParam(':request', $request, PDO::PARAM_STR);

    $stmt->execute();
    session_unset();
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
