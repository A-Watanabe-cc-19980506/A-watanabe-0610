<?php
session_start();

if ($_SERVER["REQUEST_METHOD"]!=="POST"){
  header("Location:index.php");
  exit ();
}

$errors = [];

$name = trim($_POST["name"] ?? "");
$age = trim($_POST["age"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$message = trim($_POST["message"] ?? "");
$request = trim($_POST["request"] ?? "");
$display_flg = trim($_POST["display_flg"] ?? "0");

if ($name === ""){
  $errors ["name"] = "この項目は必須です。";
} 

if ($age === ""){
  $errors["age"] = "この項目は必須です。";
}

if ($gender === ""){
  $errors["gender"] = "この項目は必須です";
}

if ($message === ""){
  $errors["message"] = "この項目は必須です";
}

// エラーがあれば戻す
if(!empty($errors)){
    $_SESSION['errors'] = $errors;
    $_SESSION["old"] = $_POST;
    header ("Location: index.php");
    exit();
}

// セッションに値を保持
$_SESSION['name'] = $name;
$_SESSION['age'] = $age;
$_SESSION['gender'] = $gender;
$_SESSION['message'] = $message;
$_SESSION['request'] = $request;
$_SESSION['display_flg'] = $display_flg;

// 年齢・性別の表示用　配列
$ages = [
  1 => '20歳未満',
  2 => '20〜29歳',
  3 => '30〜39歳',
  4 => '40〜49歳',
  5 => '50〜59歳',
  6 => '60〜69歳',
  7 => '70歳以上'
];
$genders = [
  1 => '男性',
  2 => '女性'
];

// ラベル取得
$age_label = $ages[intval($age)] ?? '';
$gender_label = $genders[intval($gender)] ?? '';

unset($_SESSION['errors']);

$_SESSION['form'] = $_POST;

?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お問い合わせ確認画面</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="confirm.css">
  </head>
  <body>
    <form id ="main_form" action ="complete.php" method = "post">

      <!--名前-->
      <div class="form_row">
        <div class="form_item">
          <strong class="form_item_text">お名前</strong>
        </div>
        <div class="form_content">
          <p class="from_text"><?= htmlspecialchars($name, ENT_QUOTES)?></p>
        </div>
      </div>

      <!--年齢-->
      <div class="form_row">
        <div class="form_item">
          <strong class="form_item_text">ご年齢</strong>
        </div>
        <div class="form_content">
          <p class="form_text"><?= htmlspecialchars($age_label, ENT_QUOTES) ?></p>
        </div>
      </div>

      <!-- 性別 -->
      <div class="form_row">
        <div class="form_item">
          <strong class="form_item_text">性別</strong>
        </div>
        <div class="form_content">
          <p class="form_text"><?= htmlspecialchars($gender_label, ENT_QUOTES) ?></p>
        </div>
      </div>

      <!-- お問い合わせ -->
      <div class="form_row form_last">
        <div class="form_item">
          <strong class="form_item_text">お問い合わせ内容</strong>
        </div>
        <div class="form_content">
          <p class="form_text"><?= nl2br(htmlspecialchars($message ?? "", ENT_QUOTES)) ?></p>
        </div>
      </div> 

      <!-- 公開・非公開 -->
      <div class="public_center">
        <input type="hidden" value="<?php echo $display_flg;?>">
        <?php
        if($display_flg == 1){
          echo '<p class="display_flg_red">問い合わせを公開する</p>';
        }else{
          echo '<p class="display_flg_black">問い合わせを公開しない</p>';
        }
        ?>
      </div>

      <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

      <div class="button_div">
        <input class="form_button" type="submit" value="送信">
        <input class="form_button" type="button" onclick="history.back()" value="戻る">
      </div>

    </form>
  </body>
</html>