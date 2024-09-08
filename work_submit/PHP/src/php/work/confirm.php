<?php
  if($_SERVER["REQUEST_METHOD"] == "POST"){
  $name = $_POST['お名前'];
  $age = $_POST['年齢'];
  $value = $_POST['性別'];
  $content = $_POST['問い合わせ'];
  } else {
  header("Location: php.php"); 
  }
  //「お名前」「問い合わせ」が空の時にエラーメッセージを表示する
  session_start();
  if(empty($_POST['お名前'])) {
    $_SESSION['flash']['お名前'] = 'この項目は必須です。';
  }
  if(empty($_POST['問い合わせ'])) {
    $_SESSION['flash']['問い合わせ'] = 'この項目は必須です。';
  }
  //「お名前」「問い合わせ」の文字数のバリデーション
  if( 30 < mb_strlen($_POST['お名前'], 'UTF-8')) {
    header('Location: php.php#contact-link');
  }
  if( 1000 < mb_strlen($_POST['問い合わせ'], 'UTF-8')) {
    header('Location: php.php#contact-link');
  }

  //「お名前」「年齢」「性別」「問い合わせ」のどれかが空の時に入力画面に戻る
  if(empty($_POST['お名前'])) {
    header('Location: php.php#contact-link');
  }
  if(empty($_POST['問い合わせ'])) {
    header('Location: php.php#contact-link');
  }
  if(empty ($_POST['年齢']) && ($_POST['性別']) ) {
    header('Location: php.php#contact-link');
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
              <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
            </div>
          </td>
        </label>
      </tr>    
      <tr class="box">
        <label for="age">
          <th class="contact-item">ご年齢</th>
          <td class="contact-body">
            <div>
              <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>
            </div>
          </td>
        </label>
      </tr>
      <tr class="box">
        <th class="contact-item" class="sex">性別</th>
        <td class="contact-body">
          <?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>
        </td>                     
      </tr>
      <tr class="box">
        <label for="caret">
          <th class="contact-item">お問い合わせ内容</th>
          <td class="contact-body">
            <?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?>
          </td>
        </label>
      </tr>
      </table>
        <div class="contact-check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
        <div class="trans-button">
          <input type="submit" value="送信" class="transport">
          <input type="button" value="戻る" onclick="history.back()" class="transport">
        </div>
  </form>             
</html>
