<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header('Location: work.php');
  exit;
}
// confirm_phpを通った
$_SESSION['form_completed'] = true;

// POST データを受け取る
$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$age = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
$gender = htmlspecialchars($_POST['gender'], ENT_QUOTES, 'UTF-8');
$question = htmlspecialchars($_POST['question'], ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['reques'], ENT_QUOTES, 'UTF-8');
$see_flg = htmlspecialchars($_POST['see_flg'], ENT_QUOTES, 'UTF-8');
// バリデーションチェック
$_SESSION['errors'] = [];
$old = $_SESSION['old'] ?? [];

// 名前のバリデーションチェック
if(empty($_POST['name'])) {
  $_SESSION['errors']['name'] = 'この項目は必須です。';
}elseif (mb_strlen($_POST['name']) > 30) {
  $_SESSION['errors']['name'] = '30文字以内で入力してください。';
}

// 年齢のバリデーションチェック
$valid_age_values = ['1', '2', '3', '4', '5', '6', '7'];
if(empty($_POST['age'])) {
  $_SESSION['errors']['age'] = 'この項目は必須です。';
}elseif (!in_array($_POST['age'], $valid_age_values, true)) {
  $_SESSION['errors']['age'] = '値が不正です。';
}

// 性別のバリデーションチェック
$valid_age_values = ['1', '2'];
if(empty($_POST['gender'])) {
  $_SESSION['errors']['gender'] = 'この項目は必須です。';
}elseif (!in_array($_POST['gender'], $valid_age_values, true)) {
  $_SESSION['errors']['gender'] = '値が不正です。';
}

// お問い合わせ内容のバリデーションチェック
if(empty($_POST['question'])) {
  $_SESSION['errors']['question'] = 'この項目は必須です。';
}elseif (mb_strlen($_POST['question']) > 1000) {
  $_SESSION['errors']['question'] = '1000文字以内で入力してください。';
}

// ご要望のバリデーションチェック
if(empty($_POST['reques'])) {
  $_SESSION['errors']['reques'] = 'この項目は必須です。';
}elseif (mb_strlen($_POST['reques']) > 1000) {
  $_SESSION['errors']['reques'] = '1000文字以内で入力してください。';
}

// エラーがあったら戻るよ
if (!empty($_SESSION['errors'])) {
  header('Location: work.php#form_id');
  exit;
}

$servername = "localhost";
$username = "user";
$password = password;
$dbname = "database";

$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "INSERT INTO contact_info (age, gender,question) VALUES ('$_POST['age']', '$_POST['gennder']','$_POST['question']')";

$conn->close();

?>

<html>
  <head>
    <meta charset="utf=8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <div class="last_section">
      <form id="main_form" method="post" action="complete.php">
        <input type="hidden" name="token" value="work.php.form">
        <div class="form_box">
          <div class="form_little_box"> 
            <div class="form_left_title">
              <strong class="left_box_name">お名前</strong>
            </div>
            <div class="right_box">
              <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
              <p class="name_text"><?php echo $name; ?>
              </p>
            </div>  
          </div>

          <div class="form_little_box">
            <div class="form_left_title">
              <strong class="left_box_name">ご年齢</strong>
            </div>
            <div class="right_box">
              <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">

              <?php
              switch($age){
                case "1":
                  $age = "20歳未満";
                  break;
                case "2":
                  $age = "20~29歳";
                  break;
                case "3":
                  $age = "30~39歳";
                  break;
                case "4":
                  $age = "40~49歳";
                  break;
                case "5":
                  $age = "50~59歳";
                  break;
                case "6":
                  $age = "60~69歳";
                  break;
                case "7":
                  $age = "70歳以上";
                  break;
              }
              ?>

              <p class><?php echo $age; ?>
              </p>
            </div>
          </div>

          <div class="form_little_box">
            <div class="form_left_title">
              <strong class="left_box_name">性別</strong>
            </div>
            <div class="right_box">
              <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">

              <?php
              switch($gender){
                case "1":
                  $gender = "男性";
                  break;
                case "2":
                  $gender = "女性";
                  break;
                }
                ?>

              <p class><?php echo $gender; ?>
              </p>
            </div>
          </div>
          <div class="form_little_box">
            <div class="form_left_title">
              <strong class="left_box_name">お問い合わせ内容</strong>
            </div>
            <div class="right_box">
              <input type="hidden" name="question" value="<?php echo htmlspecialchars($question); ?>">
              <p class="long_text"><?php echo $question; ?>
              </p>
            </div>
          </div>
          <div class="form_little_box">
            <div class="form_left_title left_bottom">
              <strong class="left_box_name">お問い合わせ内容</strong>
            </div>
            <div class="right_box right_bottom">
              <input type="hidden" name="reques" value="<?php echo htmlspecialchars($reques); ?>">
              <p class="long_text"><?php echo $reques; ?>
              </p>
            </div>
          </div>
        </div>
        <p class="see_flg">
          <?php 
          if ($see_flg == 0) {
            echo '<span class="see_0">お問い合わせを公開しない</span>'; 
            }elseif ($see_flg == 1) {
            echo '<span class="see_1">お問い合わせを公開する</span>';
            } ?></p>
        <p class="confirm_last_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button">
          <input class="form_button" type="submit" value="送信">
          <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>
      </form>
    </div>
  </body>
</html>