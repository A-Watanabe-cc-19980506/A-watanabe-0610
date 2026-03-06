<?php
  session_start();

  function h($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
  }

  $name = trim($_POST['name'] ?? '');
  $age = $_POST['age'] ?? '';
  $gender = $_POST['gender'] ?? '';
  $content = trim($_POST['content'] ?? '');

  $errors = [];

  if($name === '') $errors[]='お名前は必須です';
  if($age === '') $errors[]='年齢は必須です';
  if($gender === '') $errors[]='性別は必須です';
  if($content === '') $errors[]='内容は必須です';

  $ages = [
  '1'=>'20歳未満',
  '2'=>'20〜29歳',
  '3'=>'30〜39歳',
  '4'=>'40〜49歳',
  '5'=>'50〜59歳',
  '6'=>'60〜69歳',
  '7'=>'70歳以上'
  ];

  $genderText = ($gender==='1') ? '男性':'女性';

  /* 戻るとき値保存 */
  $_SESSION['name']=$name;
  $_SESSION['age']=$age;
  $_SESSION['gender']=$gender;
  $_SESSION['content']=$content;

  /* POST以外でリダイレクト */
  if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: work.php');
    exit;
  }

?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="work.css">
  </head>

  <body>

    <?php if($errors): ?>

    <?php foreach($errors as $e){ ?>
    <p style="color:red"><?php echo h($e); ?></p>
    <?php } ?>

    <a href="form.php#main_form">戻る</a>

    <?php else: ?>

    <form id="conf_item" action="complete.php" method="post">
      <div class="conf_contents">
        <div class="form_row">
          <div class="form_item"><strong>お名前</strong></div>
          <div class="form_content">
            <?php echo h($name); ?>
          </div>
        </div>
    
        <div class="form_row">
          <div class="form_item"><strong>ご年齢</strong></div>
          <div class="form_content">
            <?php echo h($ages[$age]); ?>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item"><strong>性別</strong></div>
          <div class="form_content">
            <?php echo h($genderText); ?>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item"><strong>お問い合わせ内容</strong></div>
          <div class="form_content">
            <?php echo nl2br(h($content)); ?>
          </div>
        </div>
      </div>
    </form>  

    <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

    <form class="button_div" method="post">
      <button formaction="complete.php">送信</button>  
      <button formaction="work.php#main_form">戻る</button>
    </form>

    <?php endif; ?>

  </body>
</html>