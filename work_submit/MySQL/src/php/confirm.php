<?php
session_start();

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

$gender_list = [
  1 => "男性",
  2 => "女性",
];


$name        = $_POST['name'] ?? '';
$age         = $_POST['age'] ?? '';
$gender      = $_POST['gender'] ?? '';
$content     = $_POST['content'] ?? '';
$request     = $_POST['request'] ?? '';
$display_flg = $_POST['display_flg'] ?? 0;

$errors = [];

if ($name === '') {
  $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
  $errors['name'] = '30文字以内で入力してください。';
}

if ($age === '') {
  $errors['age'] = 'この項目は必須です。';
} elseif (!array_key_exists($age, $ages)) {
  $errors['age'] = '値が不正です。';
}

if ($gender === '') {
  $errors['gender'] = 'この項目は必須です。';
} elseif (!array_key_exists($gender, $gender_list)) {
  $errors['gender'] = '値が不正です。';
}


if ($content === '') {
  $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
  $errors['content'] = '1000文字以内で入力してください。';
}

if (mb_strlen($request) > 1000) {
  $errors['request'] = '1000文字以内で入力してください。';
}

if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  header('Location: index.php#inquiry_link');
  exit;
}

$_SESSION['contact'] = [
  'name' => $name,
  'age' => $age,
  'gender' => $gender,
  'question' => $content,
  'request' => $request,
  'display_flg' => $display_flg,
];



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

   

      


      <div class="form_contents">

        <!-- 名前 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
              <?= htmlspecialchars($name, ENT_QUOTES) ?>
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
              echo htmlspecialchars($ages[$age], ENT_QUOTES);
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
              echo htmlspecialchars($gender_list[$gender], ENT_QUOTES);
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
              <?= nl2br(htmlspecialchars($content, ENT_QUOTES)) ?>
            </p>
          </div>
        </div>

        <div class="form_row border">
          <div class="form_item">
            <strong class="form_item_text">ご要望</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
              <?= nl2br(htmlspecialchars($request, ENT_QUOTES)) ?>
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