<?php
  session_start();

  require './validation.php';
  
  $errors = validation($_POST);

  if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: ./work.php');
    exit;
  }

  if(!empty($errors)){
    $_SESSION['errors'] = $errors;
    header('Location: ./work.php#contact');
    exit;
  }

  $ages = [
    1 => "20歳未満", 
    2 => "20〜29歳", 
    3 => "30〜39歳", 
    4 => "40〜49歳",
    5 => "50〜59歳", 
    6 => "60〜69歳", 
    7 => "70歳以上"
  ];
  $genders = [
    0 => "男性",
    1 => "女性"
  ];
  
  $user = htmlspecialchars($_POST['user']);
  $age = $ages[$_POST['age']];
  $ageAbout = array_search($_POST['age'],$ages);
  $gender = $genders[$_POST['gender']];
  $genderAbout = array_search($_POST['gender'],$genders);
  $contact = htmlspecialchars($_POST['contact']);
  $publish = htmlspecialchars($_POST['publish']);
  $request = htmlspecialchars($_POST['request']);

  $_SESSION['user'] = $user;
  $_SESSION['age'] = $_POST['age'];
  $_SESSION['gender'] = $_POST['gender'];
  $_SESSION['contact'] = $contact;
  $_SESSION['request'] = $request;


  $token = uniqid('', true);;

  $_SESSION['token'] = $token;

?>

<!DOCTYPE html>
<html>
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0" />
    <link rel="stylesheet" href="work.css" />
</head>
<body>
  <section class="confSpace">
    <form action="./complete.php" method="post">
      <table>
        <tr>
          <th>お名前</th>
          <td><?= $_SESSION['user'] ?></td>
        </tr>
        <tr>
          <th>ご年齢</th>
          <td><?= $age ?></td>
        </tr>
        <tr>
          <th>性別</th>
          <td><?= $gender ?></td>
        </tr>
        <tr>
          <th>お問い合わせ内容</th>
          <td><?= $_SESSION['contact'] ?></td>
        </tr>
        <tr>
          <th>ご要望</th>
          <td><?= $_SESSION['request'] ?></td>
        </tr>
        <input type="hidden" name="token" value="<?php echo $token;?>">
      </table>
      <?php
        if($publish === "1"){
          echo '<div class="publishYes"><p>問い合わせを公開する</p></div>';
          $_SESSION['publish'] = true;
        }else{
          echo '<div class="publishNo"><p>問い合わせを公開しない</p></div>';
          $_SESSION['publish'] = false;
        }
      ?>

      <div class="center">
        <p class="confTxt">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <input type="submit" name="submit" value="送信" />
        <button type="button" onclick="history.back();">戻る</button>
      </div>
    </form>
  </section>
</body>
</html>
