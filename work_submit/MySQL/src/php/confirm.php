<?php
session_start();

// なぜかこれを消すと動作しない
$display_flg = $_POST['display_flg'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: index.php");
  exit;
}

$ages = [
  1 => "20歳未満",
  2 => "20〜29歳",
  3 => "30〜39歳",
  4 => "40〜49歳",
  5 => "50〜59歳",
  6 => "60〜69歳",
  7 => "70歳以上",
];

$gender = [
  1 => "男性",
  2 => "女性",
];

$name = $_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$gender = $_POST["gender"] ?? "";
$content = $_POST["content"] ?? "";
$request = $_POST["request"] ?? "";

$errors = [];


if (empty($_POST["name"])) {
  $errors["name"] = "この項目は必須です。";
}

if (empty($_POST["age"])) {
  $errors["age"] = "この項目は必須です。";
}

if (empty($_POST["gender"])) {
  $errors["gender"] = "この項目は必須です。";
}

if (empty($_POST["content"])) {
  $errors["content"] = "この項目は必須です。";
}

$nameLength = $_POST["name"];
if (mb_strlen($nameLength) > 30) {
  $errors["name"] = "30文字以内で入力してください。";
}

$contentLength = $_POST["content"];
if (mb_strlen($contentLength) > 1000) {
  $errors["content"] = "1000文字以内で入力してください。";
}

$requestLength = $_POST["request"];
if (mb_strlen($requestLength) > 1000) {
  $errors["request"] = "1000文字以内で入力してください。";
}


if (!isset($_POST['gender']) || !in_array($_POST['gender'], ['1', '2'], true)) {
  $errors["gender"] = "値が不正です。";
}

if (!array_key_exists($age, $ages)) {
  $errors['age'] = "値が不正です。";
}

if (!empty($errors)) {
  $_SESSION["errors"] = $errors;
  header("Location: index.php#inquiry_link");
  exit;
}

// 入力内容をセッションに入れる


?>


<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合せ-確認</title>
  <link rel="stylesheet" href="work.css" />
</head>

<body>



  <div class="inquiry">
    <form id="main_form" method="post" action="complete.php">

      <input type="hidden" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES) ?>">
      <input type="hidden" name="age" value="<?= htmlspecialchars($age, ENT_QUOTES) ?>">
      <input type="hidden" name="gender" value="<?= htmlspecialchars($gender, ENT_QUOTES) ?>">
      <input type="hidden" name="content" value="<?= htmlspecialchars($content, ENT_QUOTES) ?>">
      <input type="hidden" name="request" value="<?= htmlspecialchars($request, ENT_QUOTES) ?>">
      <input type="hidden" name="display_flg" value="<?= htmlspecialchars($display_flg, ENT_QUOTES) ?>">


      


      <div class="form_contents">

        <!-- 名前 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
              <?= htmlspecialchars($_POST["name"], ENT_QUOTES) ?>
            </p>
          </div>
        </div>

        <!-- 年齢 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">

            <p class="long_text">
              <?php
              echo isset($_POST["age"]) ? htmlspecialchars($ages[$_POST["age"]], ENT_QUOTES) : "未選択"
              ?>
            </p>


          </div>
        </div>

        <!-- 性別 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
              <?php
              $gender_list = [
                1 => "男性",
                2 => "女性",
              ];
              echo isset($_POST["gender"]) ? $gender_list[$_POST["gender"]] : "未選択";
              ?>
            </p>
          </div>
        </div>

        <!-- お問い合わせ内容 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
              <?= nl2br(htmlspecialchars($_POST["content"], ENT_QUOTES)) ?>
            </p>
          </div>
        </div>

        <div class="form_row border">
          <div class="form_item">
            <strong class="form_item_text">ご要望</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
              <?= nl2br(htmlspecialchars($_POST["request"], ENT_QUOTES)) ?>
            </p>
          </div>
        </div>
      </div>

      <p style="font-family: Serif; text-align: center; 
      color: <?= $display_flg ? "red" : "black" ?>">
        <?= $display_flg ? "問い合わせを公開する" : "問い合わせを公開しない" ?>

      </p>




      <p class="confirm_text big">
        上記の内容でお間違いなければ、送信ボタンを押してください。
      </p>

      <!-- 送信 -->
      <div class="button_div">
        <input class="form_button" type="submit" value="送信" />
        <input class="form_button" type="button" onclick="history.back()" value="戻る" />

      </div>


    </form>



  </div>

</body>

</html>