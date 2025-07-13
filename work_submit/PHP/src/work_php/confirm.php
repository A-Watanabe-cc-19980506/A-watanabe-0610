<?php

//セッションの開始
session_start();

//バリデーションルール、エラーメッセージ定義
const USER_NAME_MAX_LENGTH = 30;
const INQUIRY_CONTENT_MAX_LENGTH = 1000;
const ERROR_REQUIRED_FIELD = "この項目は必須です。";
const ERROR_USER_NAME_MAX_LENGTH = "30文字以内で入力してください。";
const ERROR_INQUIRY_CONTENT_MAX_LENGTH = "1000文字以内で入力してください。";
const ERROR_INVALID_VALUE = "値が不正です。";
const GENDER_CODE_MALE = "1";
const GENDER_CODE_FEMALE = "2";

//年齢リスト定義
$array_Age = [
  "1" => "20歳未満",
  "2" => "20~29歳",
  "3" => "30~39歳",
  "4" => "40~49歳",
  "5" => "50~59歳",
  "6" => "60~69歳",
  "7" => "70歳以上"
];

//関数定義
//バリデーション関数
function validatePostData($postData, $array_Age)
{
  $errors = [];
  //名前チェック
  if (empty($postData["name"])) {
    $errors["name"] = ERROR_REQUIRED_FIELD;
  } elseif (mb_strlen($postData["name"]) > USER_NAME_MAX_LENGTH) {
    $errors["name"] = ERROR_USER_NAME_MAX_LENGTH;
  }

  //年齢チェック
  if (empty($postData["age"])) {
    $errors["age"] = ERROR_REQUIRED_FIELD;
  }
  //POST値が年齢リストになければ「値が不正です。」エラーを返す
  elseif (!array_key_exists($postData["age"], $array_Age)) {
    $errors["age"] = ERROR_INVALID_VALUE;
  }

  //性別チェック
  if (empty($postData["gender"])) {
    $errors["gender"] = ERROR_REQUIRED_FIELD;
  }
  //男性：1、女性：2以外は「値が不正です。」エラーを返す
  elseif (($postData["gender"] !== GENDER_CODE_MALE) && ($postData["gender"] !== GENDER_CODE_FEMALE)) {
    $errors["gender"] = ERROR_INVALID_VALUE;
  }

  //問い合わせ内容チェック
  if (empty($postData["content"])) {
    $errors["content"] = ERROR_REQUIRED_FIELD;
  } elseif (mb_strlen($postData["content"]) > INQUIRY_CONTENT_MAX_LENGTH) {
    $errors["content"] = ERROR_INQUIRY_CONTENT_MAX_LENGTH;
  }

  return $errors;
}

//エスケープ関数
function escape_html($string)
{
  return htmlspecialchars($string, ENT_QUOTES, "UTF-8");
}


// POSTリクエスト以外は入力画面にリダイレクトさせる
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit;
}

$postData = $_POST;

//バリデーション関数の呼び出し
$_SESSION["errors"] = validatePostData($postData, $array_Age);

// バリデーション違反の場合お問い合わせフォームへリダイレクト
if (!empty($_SESSION["errors"])) {
  header("Location: index.php#inquiry_form_link");
  exit;
}

//画面表示用変数
$userName = $postData["name"] ?? "";
$ageCode = $postData["age"] ?? "";
$ageValue = $array_Age[$postData["age"]] ?? "";
$genderCode = $postData["gender"] ?? "";
$genderValue = (($postData["gender"] ?? "") === GENDER_CODE_MALE) ? "男性" : "女性";
$inquiryContent = $postData["content"] ?? "";

?>


<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-確認</title>
  <link rel="stylesheet" href="../CSS/work_php.css">
</head>

<body>
  <!-- 確認画面 -->
  <div class="inquiry_form">
    <form id="main_form" action="complete.php" method="POST">
      <div class="form_body">
        <!-- 名前 -->
        <div class="form_group">
          <div class="form_label_container">
            <strong class="form_label">お名前</strong>
          </div>
          <div class="form_input_container">
            <input type="hidden" name="name" value="<?= escape_html($userName) ?>">
            <p class="long_text"><?= escape_html($userName) ?></p>
          </div>
        </div>
        <!-- 年齢 -->
        <div class="form_group">
          <div class="form_label_container">
            <strong class="form_label">ご年齢</strong>
          </div>
          <div class="form_input_container">
            <input type="hidden" name="age" value="<?= escape_html($ageCode) ?>">
            <p class="long_text"><?= escape_html($ageValue) ?></p>
          </div>
        </div>
        <!-- 性別 -->
        <div class="form_group">
          <div class="form_label_container">
            <strong class="form_label">性別</strong>
          </div>
          <div class="form_input_container">
            <input type="hidden" name="gender" value="<?= escape_html($genderCode) ?>">
            <p class="long_text"><?= escape_html($genderValue) ?></p>
          </div>
        </div>
        <div class="form_group">
          <div class="form_label_container">
            <strong class="form_label">お問い合わせ内容</strong>
          </div>
          <div class="form_input_container">
            <input type="hidden" name="content" value="<?= escape_html($inquiryContent) ?>">
            <p class="long_text"><?= escape_html($inquiryContent) ?></p>
          </div>
        </div>
      </div>
      <p class="form_confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="form_button_container">
        <input class="form_button" type="submit" value="送信">
        <input class="form_button" type="button" onclick=history.back() value="戻る">
      </div>
    </form>
  </div>
</body>

</html>