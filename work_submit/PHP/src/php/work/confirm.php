<?php
  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $value = $_POST['sex'];
    $content = $_POST['content'];
    } else {
    header("Location: index.php"); 
  }
  //「お名前」「性別」「問い合わせ」が空の時にエラーメッセージを表示する
  session_start();
  if(empty($_POST['name'])) {
    $_SESSION['flash']['name'] = 'この項目は必須です。';
  }
  if(empty($_POST['sex'])) {
    $_SESSION['flash']['sex'] = 'この項目は必須です。';
  }
  if(empty($_POST['content'])) {
    $_SESSION['flash']['content'] = 'この項目は必須です。';
  }
  //「年齢」の選択肢にない値が送られた場合にエラーメッセージを表示する
  $age_data = ['20歳未満',
               '20~29歳',
               '30~39歳',
               '40~49歳',
               '50~59歳',
               '60~69歳',
               '70歳以上'
              ];
  if(empty(in_array($age,$age_data))){
    $_SESSION['flash']['age'] = '値が不正です。';
    header('Location: index.php#contact-link');
  }
  //「お名前」「問い合わせ」の内容が文字数制限より多い場合にエラーメッセージを表示する
  if( 30 < mb_strlen($_POST['name'], 'UTF-8')) {
    $_SESSION['flash']['name'] = '30文字以内で入力して下さい。';
    header('Location: index.php#contact-link');
  }
  if( 1000 < mb_strlen($_POST['content'], 'UTF-8')) {
    $_SESSION['flash']['content'] = '1000文字以内で入力して下さい。';
    header('Location: index.php#contact-link');
  }
  //「お名前」「年齢」「性別」「問い合わせ」のどれかが空の時に入力画面に戻る
  if(isset($_SESSION['flash'])) {
    header('Location: index.php#contact-link');
  }
  //ゲットメソッドで開いた時の処理
  if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(empty($_POST['name'])) {
      $_SESSION['flash']['name'] = '';
    }
    if(empty($_POST['sex'])) {
      $_SESSION['flash']['sex'] = '';
    }
    if(empty($_POST['content'])) {
      $_SESSION['flash']['content'] = '';
    }
    $age_data = ['20歳未満',
                 '20~29歳',
                 '30~39歳',
                 '40~49歳',
                 '50~59歳',
                 '60~69歳',
                 '70歳以上'
                ];
    if(empty(in_array($age,$age_data))){
      $_SESSION['flash']['age'] = '';
    }
    header("Location: index.php"); 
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
