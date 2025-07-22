<?php

  session_start();

  // POST以外でのアクセスで入力画面にリダイレクト
  if($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work_main.php'); 
    exit;
  }

  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    // トークンが一致しなかったら以下失敗
    die('お問い合わせの送信に失敗しました');
  }

  // 必須項目、違反の確認

  //お名前
  if(empty($_POST['name'])) {
    $_SESSION['flash']['name'] = 'この項目は必須です。';
  } elseif (30 < mb_strlen($_POST['name'], 'UTF-8') ) {
    $_SESSION['flash']['name'] = '30文字以内で入力してください。';
  }
  

  //年齢
  if(empty($_POST['age'])) {
    $_SESSION['flash']['age'] = 'この項目は必須です。';
  } elseif ($_POST['age'] <= 0 || $_POST['age'] >= 8) {
    $_SESSION['flash']['age'] = '値が不正です。';
  }

  //性別
  if(empty($_POST['gender'])) {
    $_SESSION['flash']['gender'] = 'この項目は必須です。';
  } elseif ($_POST['gender'] <= 0 || $_POST['gender'] >= 3) {
    $_SESSION['flash']['gender'] = '値が不正です。';
  }

  //お問い合わせ内容
  if(empty($_POST['aspiration'])) {
    $_SESSION['flash']['aspiration'] = 'この項目は必須です。';
  } elseif (1000 < mb_strlen($_POST['aspiration'], 'UTF-8') ) {
    $_SESSION['flash']['aspiration'] = '1000文字以内で入力してください。';
  }


  // お問い合わせ項目のエラーメッセージが代入されていれば、リダイレクト
  if(isset($_SESSION['flash'])) {
    header('Location: work_main.php#inquiry_title');
    exit;
  }

  // 入力があった場合、一旦セッションに保存
  $_SESSION['original']['name'] = $_POST['name'];
  $_SESSION['original']['age'] = $_POST['age'];
  $_SESSION['original']['gender'] = $_POST['gender'];
  $_SESSION['original']['aspiration'] = $_POST['aspiration'];

  mb_language("Japanese");
  mb_internal_encoding("UTF-8");

  // ワンタイムトークン生成
  $toke_byte = openssl_random_pseudo_bytes(16);
  $csrf_token = bin2hex($toke_byte);

  // トークンをセッションに保存
  $_SESSION['csrf_token'] = $csrf_token;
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
        <?php
          
          $age_val = '';
          if($_POST["age"] == 1){
            $age_val = '20歳未満';
          } elseif($_POST["age"] == 2){
            $age_val = '20~29歳';
          } elseif($_POST["age"] == 3){
            $age_val = '30~39歳';
          } elseif($_POST["age"] == 4){
            $age_val = '40~49歳';
          } elseif($_POST["age"] == 5){
            $age_val = '50~59歳';
          } elseif($_POST["age"] == 6){
            $age_val = '60~69歳';
          } elseif($_POST["age"] == 7){
            $age_val = '70歳以上';
          }

          $gender_val = '';
          if($_POST["gender"] == 1){
            $gender_val = '男性';
          } elseif($_POST["gender"] == 2){
            $gender_val = '女性';
          }

        ?>
        <div class="inquiry_input_fields">

          <div class="name_input_field_div">
            <div class="name_input_field">
              <p class="answer_text"><?php echo $_POST["name"]; ?></p>
            </div>
          </div>

          <div class="age_input_field_div">
            <div class="age_input_field">
              <p class="answer_text"><?php echo $age_val; ?></p>
            </div >
          </div>

          <div class="gender_div">
            <p class="answer_text"><?php echo $gender_val; ?></p>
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
        <form action="work_completion.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
          <input id="send_button" type="submit" value="送信">
        </form>
        <a href="work_main.php#inquiry_title">
          <input id="send_button" type="submit" value="戻る">
        </a>
      </div>

    </main>
  </body>
</html>