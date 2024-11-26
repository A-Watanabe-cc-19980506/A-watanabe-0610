<?php
  session_start();

  if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: ./work.php');
  }

  $user = $_SESSION['user'];
  $age = (int)$_SESSION['age'];
  $gender = (int)$_SESSION['gender'];
  $genderAbout = (int)$_SESSION['genderAbout'];
  $question = $_SESSION['contact'];
  $display_flg = (int)$_SESSION['publish'];
  $request = $_SESSION['request'];

  // 二重登録防止処理
  $token = isset($_POST["token"]) ? $_POST["token"] : "";
  $session_token = isset($_SESSION["token"]) ? $_SESSION["token"] : "";
  unset($_SESSION["token"]);

  require './dbConnection.php';

  if($token != "" && $token == $session_token) {
    try{
      $sql ="INSERT INTO contact_info (name, age, gender, question, display_flg, request) VALUES(:user, :age, :gender, :question, :display_flg, :request)";
      $st = $db->prepare($sql);
      $st->execute([
        ':user' => $user,
        ':age' => $age,
        ':gender' => $gender,
        ':question' => $question,
        ':display_flg' => $display_flg,
        ':request' => $request
      ]);

    }catch(PDOException $e){
      echo "データベースエラー" . $e->getMessage();
    }
  }

?>
<!DOCTYPE html>
<html>
<head>
  <title>株式会社LWF</title>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="./work.css" />
</head>
<body>
  <div class="center">
    <p class="tha" style="font-weight: 900;">お問い合わせいただき、誠にありがとうございました。</p>
  </div>
    <p class="between"><a href="./work.php">トップへ戻る</a></p>
</body>
</html>
