<?php
  if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: index.php"); 
    exit();
  } else {
    $name = $_POST['name'];
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $question = $_POST['question'];
    $display_flg = $_POST['display_flg'];
    $request = $_POST['request'];
  }

  $age_data = [];
  for ($i = 0;$i < 7;$i++){
    $age_data[] = $i;
  }
  $age_data[0] = '20歳未満';
  for ($i = 3; $i < 8; $i++) {
    $age_data[$i-2] = ($i-1).'0歳以上~'.$i.'0歳';
  }
  $age_data[6] = '70歳以上';
  
  $_SESSION['flash'] = [];
  //「お名前」「性別」「問い合わせ」が空の時にエラーメッセージを表示する
  session_start();
  if(empty($_POST['name'])) {
    $_SESSION['flash']['name'] = 'この項目は必須です。';
  }
  if(empty($_POST['gender'])) {
    $_SESSION['flash']['gender'] = 'この項目は必須です。';
  }
  if(empty($_POST['question'])) {
    $_SESSION['flash']['content'] = 'この項目は必須です。';
  }
  //「年齢」の選択肢にない値が送られた場合にエラーメッセージを表示する
  if(empty(0 <= $age && $age < 7)){
    $_SESSION['flash']['age'] = '値が不正です。';
    header('Location: index.php#contact-link');
    exit();
  }
  //「お名前」「問い合わせ」の内容が文字数制限より多い場合にエラーメッセージを表示する
  if( 30 < mb_strlen($_POST['name'], 'UTF-8')) {
    $_SESSION['flash']['name'] = '30文字以内で入力して下さい。';
    header('Location: index.php#contact-link');
    exit();
  }
  if( 1000 < mb_strlen($_POST['question'], 'UTF-8')) {
    $_SESSION['flash']['question'] = '1000文字以内で入力して下さい。';      
    header('Location: index.php#contact-link');
    exit();
  }
  //  「ご要望」の文字数制限を超えた場合にエラーメッセージを表示する
  if( 1000 < mb_strlen($_POST['request'], 'UTF-8')) {
    $_SESSION['flash']['request'] = '1000文字以内で入力して下さい。';      
    header('Location: index.php#contact-link');
    exit();
  }
  //「お名前」「年齢」「性別」「問い合わせ」のどれかが空の時に入力画面に戻る
  if(isset($_SESSION['flash'])) {
    header('Location: index.php#contact-link');
    exit();
  }
?>

<html>
  <head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="confirm.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
  <form action="complete.php" method="POST">
    <table class="contact-table" cellpadding="0" cellspacing="0">
      <tr class="box">
        <label for="name">
          <th class="contact-item">お名前</th>
          <td class="contact-body">
            <div>
              <input type="hidden" id="name" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"><?php print $name;?>
            </div>
          </td>
        </label>
      </tr>    
      <tr class="box">
        <label for="age">
          <th class="contact-item">ご年齢</th>
          <td class="contact-body">
            <div>
              <input type="hidden" id="age" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>"><?php print $age_data[$age];?>
            </div>
          </td>
        </label>
      </tr>
      <tr class="box">
        <th class="contact-item" class="gender">性別</th>
        <td class="contact-body">
          <input type="hidden" id="gender" name="gender" value="<?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?>"><?php print $gender;?>
        </td>                     
      </tr>
      <tr class="box">
        <label for="question">
          <th class="contact-item">お問い合わせ内容</th>
          <td class="contact-body">
            <input type="hidden" id="question" name="question" value="<?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?>"><?php print $question;?>
          </td>
        </label>
      </tr>
      <tr class="box">
        <label for="request">
          <th class="contact-item">ご要望</th>
          <td class="contact-body">
            <input type="hidden" id="request" name="request" value="<?php echo htmlspecialchars($request, ENT_QUOTES, 'UTF-8'); ?>"><?php print $request;?>
          </td>
        </label>
      </tr>
      </table>
      <div class="display_flg">
        <?php
          if(isset($_POST['display_flg'])){
            $color = 'red';
            $_POST['display_flg'] = '問い合わせを公開する';
          } else {
            $display_flg = 1;
            $_POST['display_flg'] = '問い合わせを公開しない';
          }
        ?>
        <input type="hidden" id="display_flg" name="display_flg" value=<?php echo $display_flg ?>><span  style="color: <?php echo $color; ?>"><?php echo $_POST['display_flg']; ?></span>
      </div>
      <div class="contact-check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
      <div class="trans-button">
        <input type="submit" value="送信" class="transport">
        <input type="button" value="戻る" onclick="history.back()" class="transport">
      </div>
  </form>             
</html>
