<?php

  session_start();

  // 必須項目の確認
  if(empty($_POST['name'])) {
    $_SESSION['flash']['name'] = 'この項目は必須です。';
  }

  if(empty($_POST['aspiration'])) {
    $_SESSION['flash']['aspiration'] = 'この項目は必須です。';
  }

  if(empty($_POST['gender'])) {
    $_SESSION['flash']['gender'] = 'この項目は必須です。';
  }

  // 入力があった場合、一旦セッションに保存
  $_SESSION['original']['name'] = $_POST['name'];
  $_SESSION['original']['age'] = $_POST['age'];
  $_SESSION['original']['gender'] = $_POST['gender'];
  $_SESSION['original']['aspiration'] = $_POST['aspiration'];


  // お名前,性別,お問い合わせ内容のいずれかが入力されていなければ、リダイレクト
  if(empty($_POST['name']) || empty($_POST['gender']) || empty($_POST['aspiration'])) {
    header('Location: work_main.php#inquiry_title');
    exit();
  }

  // POST以外でのアクセスで入力画面にリダイレクト
  if($_SERVER["REQUEST_METHOD"] != "POST"){
    header('Location: work_main.php'); 
    exit;
  }

  mb_language("Japanese");
  mb_internal_encoding("UTF-8");

?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="css/work_confirmation.css">
    <!--スマホ等の画面読み込み-->
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <main>

      <!--お問い合わせフォーム-->
      
      <div class="inquiry_all">

        <!--ラベル-->

        <div class="inquiry_labels_div">
          <div class="introduce_labels_div">
            <p class="introduce">お名前</p>
          </div>
          <div class="introduce_labels_div">
            <p class="introduce">ご年齢</p>
          </div>
          <div class="introduce_labels_div">
            <p class="introduce">性別</p>
          </div>
          <div class="details_label_div">
            <p class="introduce">お問い合わせ内容</p>
          </div>
        </div>

        <!--入力欄-->

        <div class="inquiry_input_fields">

          <div class="name_input_field_div">
            <div class="name_input_field">
              <p class="answer_text"><?php echo $_POST["name"]; ?></p>
            </div>
          </div>

          <div class="age_input_field_div">
            <div class="age_input_field">
              <p class="answer_text"><?php echo $_POST["age"]; ?></p>
            </div >
          </div>

          <div class="gender_div">
            <p class="answer_text"><?php echo $_POST["gender"]; ?></p>
          </div>

          <div class="details_div">
            <p class="answer_text"><?php echo $_POST["aspiration"]; ?></p>
          </div>
        </div>
      </div>
      
      <!--送信前の確認-->

      <p class="Confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

      <!--送信ボタン-->
      <div class="send_button_div">
        <a href="work_completion.php">
          <input id="send_button" type="submit" value="送信">
        </a>
        <a href="work_main.php#inquiry_title">
          <input id="send_button" type="submit" value="戻る">
        </a>
      </div>

    </main>
  </body>
</html>