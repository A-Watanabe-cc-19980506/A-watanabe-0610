<?php
session_start();

//POST形式以外でアクセスされた時はリダイレクト
if($_SERVER['REQUEST_METHOD']!='POST'){
  header('location:input.php');
  exit;
}

//二重送信防止用トークンの発行
$token = uniqid('',true);;
//トークンをセッション変数にセット
$_SESSION['token'] = $token;

//セッション指定
$_SESSION['name']        = $_POST['name'];
$_SESSION['age']         = $_POST['age'];
$_SESSION['gender']      = $_POST['gender'];
$_SESSION['content']     = $_POST['content'];
$_SESSION['request']     = $_POST['request'];
$_SESSION['display_flg'] = $_POST['display_flg'];

//変数の定義
$name        = $_POST['name'];
$age         = $_POST['age'];
$gender      = $_POST['gender'];
$content     = $_POST['content'];
$request     = $_POST['request'];
$display_flg = $_POST['display_flg'];

$array_age = [
  1 => "20歳未満",
  2 => "20~29歳",
  3 => "30~39歳",
  4 => "40~49歳",
  5 => "50~59歳",
  6 => "60~69歳",
  7 => "70歳以上",
];

$array_gender = [
  1 => "男性",
  2 => "女性",
];


//指定するエラーを全て変数に格納
$_SESSION['errors'] = [];
  // 名前
  if (empty($name)) {
    $_SESSION['errors']['name'] = "この項目は必須です。";
  } else if (mb_strlen($name) > 30) {
    $_SESSION['errors']['name'] = "30文字以内で入力してください。";
}
  // 年齢
  if (empty($age)) {
    $_SESSION['errors']['age'] = "この項目は必須です。";
  } else if(!array_key_exists($age,$array_age)){
    $_SESSION["errors"]["age"] = "値が不正です。";
}
  
  // 性別
  if (empty($gender)) {
    $_SESSION['errors']['gender'] = "この項目は必須です。";
  } else if(!array_key_exists($gender,$array_gender)){
    $_SESSION["errors"]["gender"] = "値が不正です。";
}

  // お問い合わせ内容
  if (empty($content)) {
    $_SESSION['errors']['content'] = "この項目は必須です。";
  } else if (mb_strlen($content) > 1000) {
    $_SESSION['errors']['content'] = "1000文字以内で入力してください。";
  }
  //ご要望
  if (mb_strlen($request) > 1000) {
    $_SESSION['errors']['request'] = "1000文字以内で入力してください。";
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
                   echo "<p style='word-break: break-all;'>",$name,"</p>"; 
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
                  echo "<p style='word-break: break-all;'>",$array_age[$age],"</p>"; 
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
                echo "<p style='word-break: break-all;'>",$array_gender[$gender],"</p>"; 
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
                echo "<p style='word-break: break-all;'>",nl2br($content),"</p>";
              ?>
              </div>
            </div>
            <!--ご要望-->
            <div class="form_row">
              <div class="form_item">
                <strong>ご要望</strong>
              </div>
              <div class="form_content2"> 
              <?php
                echo "<p style='word-break: break-all;'>",nl2br($request),"</p>";
              ?>
              </div>
            </div>
          </div>
          <?php
        if (!empty($display_flg)) {
            echo "<p style='color: red; text-align: center;'>問い合わせを公開する</p>";
        } else {
            echo "<p style='text-align: center;'>問い合わせを公開しない</p>";
        }
        ?>
         <input type="hidden" name="token" value="<?php echo $token;?>">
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
