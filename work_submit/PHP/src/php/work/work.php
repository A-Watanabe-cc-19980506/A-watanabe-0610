<?php
  if($_SERVER["REQUEST_METHOD"] == "POST"){
  $name = $_POST['お名前'];
  $age = $_POST['年齢'];
  $value = $_POST['性別'];
  $content = $_POST['問い合わせ'];
  } else {
  header("Location: php.php"); 
  }

  session_start();
  if(isset($_POST['お名前']) && ($_POST['年齢']) && ($_POST['性別']) && ($_POST['問い合わせ'])){
    session_destroy();
  }else{
    header("Location: php.php#contact-link");
  }

  if(empty($_POST['お名前'])) {
    $_SESSION['flash']['お名前'] = 'この項目は必須です。';
  }
  if(empty($_POST['問い合わせ'])) {
    $_SESSION['flash']['問い合わせ'] = 'この項目は必須です。';
  }

  if(empty($_POST['お名前']) && ($_POST['年齢']) && ($_POST['性別']) && ($_POST['問い合わせ'])) {
    header('Location: work.php#contact-link');
  }
?>

<html>
  <head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="confirm.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
  <form action="goal.php" method="POST">
    <table class="contact-table" cellpadding="0" cellspacing="0">
      <tr class="box">
        <label for="name">
          <th class="contact-item">お名前</th>
          <td class="contact-body">
            <div class="name">
              <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
            </div>
          </td>
        </label>
      </tr>    
      <tr class="box">
        <label for="age">
          <th class="contact-item">ご年齢</th>
          <td class="contact-body">
            <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>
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
        <br>
        <div class="trans-button">
          <input type="submit" value="送信" class="transport">
          <button type="button" onclick="history.back()" class="transport">戻る</button>
        </div>
  </form>             
</html>
