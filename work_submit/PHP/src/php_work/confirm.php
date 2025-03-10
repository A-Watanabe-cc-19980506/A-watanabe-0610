<?php
session_start();

//POST形式以外でアクセスされた時はリダイレクト
if($_SERVER['REQUEST_METHOD']!='POST'){
  header('location:input.php');
  exit;
}

//セッション指定
$_SESSION['name']    = $_POST['name'];
$_SESSION['gender']  = $_POST['gender'];
$_SESSION['age']     = $_POST['age'];
$_SESSION['content'] = $_POST['content'];

//変数の定義
$name    = $_POST['name'];
$gender  = $_POST['gender'];
$age     = $_POST['age'];
$content = $_POST['content'];


//指定するエラーを全て変数に格納
$_SESSION['errors'] = [];
  // 名前
  if (empty($name)) {
    $_SESSION['errors']['name'] = "この項目は必須です。";
  } else if (mb_strlen($name) > 30) {
    $_SESSION['errors']['name'] = "30文字以内で入力してください。";
}
  // 年齢
  $acceptableAges = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"];
  if (empty($age)) {
    $_SESSION['errors']['age'] = "この項目は必須です。";
  } else if (!in_array($age, $acceptableAges, true)) {
    $_SESSION['errors']['age'] = "値が不正です。";
  }
  
  // 性別
  $acceptableGender = ['男性','女性'];
  if (empty($gender)) {
    $_SESSION['errors']['gender'] = "この項目は必須です。";
  } else if (!in_array($gender, $acceptableGender, true)) {
    $_SESSION['errors']['gender'] = "値が不正です。";
  }
  // お問い合わせ内容
  if (empty($content)) {
    $_SESSION['errors']['content'] = "この項目は必須です。";
  } else if (mb_strlen($content) > 1000) {
    $_SESSION['errors']['content'] = "1000文字以内で入力してください。";
  }

//エラーが１つでもあればフォーム欄にリダイレクト
if (!empty($_SESSION['errors'])){
  header('Location: input.php#form_link');
  exit;
}

?>
<html>
  <head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <section class="form_container">
      <div class="form_wrapper">
        <form id="main_form" action="completion.php" method="post" >
          <div class="form_table">
            <!--お名前-->
            <div class="form_row">
              <div class="form_item">
                <strong>お名前</strong>
              </div>
              <div class="form_content2"> 
                <div class="confirm">
                  <?php
                   echo $_POST["name"]; 
                  ?>
                </div> 
              </div>
            </div>
             <!--年齢-->
             <div class="form_row">
              <div class="form_item">
                <strong>ご年齢</strong>
              </div>
              <div class="form_content2"> 
                <?php
                  echo $_POST["age"]; 
                ?>
              </div>
            </div>
            <!--性別-->
            <div class="form_row">
              <div class="form_item">
                <strong>性別</strong>
              </div>
              <div class="form_content2"> 
              <?php
                echo $_POST["gender"]; 
              ?>
              </div>
            </div>
             <!--お問い合わせ内容-->
             <div class="form_row">
              <div class="form_item">
                <strong>お問い合わせ内容</strong>
              </div>
              <div class="form_content2"> 
              <?php
                echo nl2br($_POST["content"]); 
              ?>
              </div>
            </div>
          </div>
          <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
          <div class="button_wrapper">
            <div class="button_div">
               <input  class="form_button" type="submit" name="send" value="送信">
               <input class="form_button" type="button" onclick="history.back()" name="back" value="戻る">
             </div>
          </div>   
        </form>  
      </div>
    </section>
  </body>
</html>
