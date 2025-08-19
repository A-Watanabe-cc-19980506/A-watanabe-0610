<?php
  session_start();

  // POST以外でのアクセスで入力画面にリダイレクト
  if($_SERVER["REQUEST_METHOD"] != 'POST') {
    header('Location: work_main.php'); 
    exit;
  }

  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    // トークンが一致しなかったら以下失敗
    die('お問い合わせの送信に失敗しました');
  }

  $age = $_POST['age'];
  $age_val = [
             '1' => '20歳未満',
             '2' => '20~29歳',
             '3' => '30~39歳',
             '4' => '40~49歳',
             '5' => '50~59歳',
             '6' => '60~69歳',
             '7' => '70歳以上'
             ];

  $gender_val = '';
  if($_POST["gender"] == 1){
    $gender_val = '男性';
  } elseif($_POST["gender"] == 2){
    $gender_val = '女性';
  }

  // 必須項目、違反の確認

  //お名前
  if(empty($_POST['name'])) {
    $_SESSION['error']['name'] = 'この項目は必須です。';
  } elseif (30 < mb_strlen($_POST['name'], 'UTF-8') ) {
    $_SESSION['error']['name'] = '30文字以内で入力してください。';
  }
  
  //年齢
  if(empty($_POST['age'])) {
    $_SESSION['error']['age'] = 'この項目は必須です。';
  } elseif ($_POST['age'] <= 0 || $_POST['age'] >= 8) {
    $_SESSION['error']['age'] = '値が不正です。';
  }

  //性別
  if(empty($_POST['gender'])) {
    $_SESSION['error']['gender'] = 'この項目は必須です。';
  } elseif ($_POST['gender'] <= 0 || $_POST['gender'] >= 3) {
    $_SESSION['error']['gender'] = '値が不正です。';
  }

  //お問い合わせ内容
  if(empty($_POST['aspiration'])) {
    $_SESSION['error']['aspiration'] = 'この項目は必須です。';
  } elseif (1000 < mb_strlen($_POST['aspiration'], 'UTF-8') ) {
    $_SESSION['error']['aspiration'] = '1000文字以内で入力してください。';
  }

  //ご要望
  if(1000 < mb_strlen($_POST['request'], 'UTF-8') ) {
    $_SESSION['error']['request'] = '1000文字以内で入力してください。';
  }

  // お問い合わせ項目のエラーメッセージが代入されていれば、リダイレクト
  if(isset($_SESSION['error'])) {
    header('Location: work_main.php#inquiry_title');
    exit;
  }

  // 入力があった場合、一旦セッションに保存
  $_SESSION['form_data']['name'] = $_POST['name'];
  $_SESSION['form_data']['age'] = $_POST['age'];
  $_SESSION['form_data']['gender'] = $_POST['gender'];
  $_SESSION['form_data']['aspiration'] = $_POST['aspiration'];
  $_SESSION['form_data']['request'] = $_POST['request'];
  $_SESSION['form_data']['checkbox'] = $_POST['checkbox'];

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

        <!--お名前-->
        <div class="introduce">
          <div class="labels_div">
            <p class="lebels">お名前</p>
          </div>
          <div class="answers_text_div">
            <p class="answers_text"><?php echo $_POST["name"]; ?></p>
          </div>
        </div>

        <!--ご年齢-->
        <div class="introduce">
          <div class="labels_div">
            <p class="lebels">ご年齢</p>
          </div>
          <div class="answers_text_div">
            <p class="answers_text"><?php echo $age_val[$age]; ?></p>
          </div>
        </div>

        <!--性別-->
        <div class="introduce">
          <div class="labels_div">
            <p class="lebels">性別</p>
          </div>
          <div class="answers_text_div">
            <p class="answers_text"><?php echo $gender_val; ?></p>
          </div>
        </div>

        <!--お問い合わせ内容-->
        <div class="introduce">
          <div class="labels_div">
            <p class="lebels">お問い合わせ内容</p>
          </div>
          <div class="answers_text_div">
            <p class="answers_text"><?php echo $_POST["aspiration"]; ?></p>
          </div>
        </div>

        <!--ご要望-->
        <div class="introduce">
          <div class="request_labels_div">
            <p class="lebels">ご要望</p>
          </div>
          <div class="request_text_div">
            <p class="answers_text"><?php echo $_POST["request"]; ?></p>
          </div>
        </div>
      </div>

      <!--チェックボックス-->
      <div class="public">
        <?php
          if ($_POST["checkbox"] === '1'){
            echo '<p class="check_on">問い合わせを公開する</p>';
          } else{
            echo '<p class="check_off">問い合わせを公開しない</p>';
          }
        ?>
      </div>
      
      <!--送信前の確認-->

      <p class="Confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

      <!--送信ボタン-->
      <div class="send_button_div">
        <form action="work_completion.php" method="POST">
          <!--トークン送信-->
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