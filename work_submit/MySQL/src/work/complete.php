<?php
session_start();
require 'pdo.php';

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    session_destroy();
    header('Location:work.php#form-jump');
    exit();
  }

  $name = $_SESSION['name'];
  $age = $_SESSION['age'];
  $gender = $_SESSION['gender'];
  $content = $_SESSION['content'];
  $request = $_SESSION['request'];
  $open = isset($_SESSION['open']) && $_SESSION['open'] === 'on' ? 1 : 0;
  
  if ($gender == "男性"){
    $gender = 1;
  } else {
    $gender = 2;
  }

  $age_num = [
    "20歳未満" => 1,
    "20~29歳" => 2,
    "30~39歳" => 3,
    "40~49歳" => 4,
    "50~59歳" => 5,
    "60歳以上" => 6,
  ];
  $age = isset($age_num[$age]) ? $age_num[$age] : 0; 

  try{
    $sql = ("INSERT INTO database.contact_info (name, age, gender, question, display_flg, request)
                VALUES (:name, :age, :gender, :content, :open, :request)");

    $stmt = $dbh->prepare($sql);
    
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindParam(':content', $content, PDO::PARAM_STR);
    $stmt->bindParam(':open', $open, PDO::PARAM_BOOL);
    $stmt->bindParam(':request', $request, PDO::PARAM_STR);

    $stmt->execute();

    session_destroy();

  } catch(PDOException $e) {
    echo $e->getMessage();
    exit;
  }

 ?>
<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <div class="complete-message">
      お問い合わせいただき、誠にありがとうございました。
    </div>
    <a href="work.php" class="back-work">トップへ戻る</a>
  </body>
</html>