<?php
  session_start();

   /* POST以外でリダイレクト */
  if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    session_unset();
    session_destroy();
    header('Location: work.php');
    exit;
  }
  function h($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
  }

  $name = trim($_POST['name'] ?? '');
  $age = $_POST['age'] ?? '';
  $gender = $_POST['gender'] ?? '';
  $question = trim($_POST['question'] ?? '');
  $request = trim($_POST['request'] ?? '');
  $display_flg = $_POST['display_flg'] ?? '0';

  $errors = [];

  if($name === '') $errors['name'] = 'この項目は必須です。';
  if($age === '') $errors['age'] = 'この項目は必須です。';
  if($gender === '') $errors['gender'] = 'この項目は必須です。';
  if($question === '') $errors['question'] = 'この項目は必須です。';

  if($name !== '' && mb_strlen($name) > 30) $errors['name'] = '30文字以内で入力してください。';
  if($question !== '' && mb_strlen($question) > 1000) $errors['question'] = '1000文字以内で入力してください。';
  if($request !== '' && mb_strlen($request) > 1000) $errors['request'] = '1000文字以内で入力してください。';


  if($errors){
    $_SESSION['errors'] = $errors;
    header('Location: work.php#main_form');
    exit;
  }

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
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="work.css">
  </head>

  <body>

    <form id="conf_item" action="complete.php" method="post">

      <input type="hidden" name="name" value="<?php echo h($name); ?>">
      <input type="hidden" name="age" value="<?php echo h($age); ?>">
      <input type="hidden" name="gender" value="<?php echo h($gender); ?>">
      <input type="hidden" name="question" value="<?php echo h($question); ?>">
      <input type="hidden" name="request" value="<?php echo h($request); ?>">
      <input type="hidden" name="display_flg" value="<?php echo h($display_flg); ?>">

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
            <?php echo nl2br(h($question)); ?>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item"><strong>ご要望</strong></div>
          <div class="form_content">
            <?php echo nl2br(h($request)); ?>
          </div>
        </div>

      </div> 

      <div class="display_result">
        <?php if ($display_flg == '1'): ?>
          <p class="display_yes">問い合わせを公開する</p>
        <?php else: ?>
          <p class="display_no">問い合わせを公開しない</p>
        <?php endif; ?>
      </div>

      <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

      <div class="button_div">
        <button type="submit">送信</button>  
        <button type="submit" formaction="work.php#main_form">戻る</button>
      </div>
    </form>

  </body>
</html>