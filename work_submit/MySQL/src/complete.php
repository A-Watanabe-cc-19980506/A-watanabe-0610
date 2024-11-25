<?php
  session_start();
  //ゲットメソッドで開いた時の処理
  if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: index.php"); 
    exit();
  }
  
  require('dbc.php');

  //SQL文(クエリ作成)
  $name        = htmlspecialchars($_SESSION['posted_data']["name"], ENT_QUOTES);
  $age         = intval(htmlspecialchars(($_SESSION['posted_data']["age"]), ENT_QUOTES));
  $gender      = htmlspecialchars($_SESSION['posted_data']["gender"], ENT_QUOTES);
  $question    = htmlspecialchars($_SESSION['posted_data']["question"], ENT_QUOTES);
  $display_flg = intval(htmlspecialchars($_SESSION['posted_data']["display_flg"], ENT_QUOTES));
  $request     = htmlspecialchars($_SESSION['posted_data']["request"], ENT_QUOTES);

  if($_SESSION['posted_data']["gender"] == '男性'){
    $gender = 0;
  } else {
    $gender = 1;
  }
  var_dump($name);
  var_dump($age);
  var_dump($gender);
  var_dump($question);
  var_dump($display_flg);
  var_dump($request);

  $sql = "INSERT INTO contact_info (name,age,gender,question,display_flg,request) VALUES (:name,:age,:gender,:question,:display_flg,:request)";
  $stmt = $dbh->prepare($sql);
  
  //プレースホルダーに値をセットし、SQL文を作成
  $stmt->execute(array(':name' => $name,':age' => $age,':gender' => $gender,':question' => $question,':display_flg' => $display_flg,':request' => $request));
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="complete.css">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <div class="complete">
            <p>お問い合わせいただき、誠にありがとうございました。</p>
        </div>
        <div class="start">
            <a href="index.php">トップへ戻る</a>
        </div>
    </body>
</html>