<?php
session_start();

   if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}
    if (!isset($_POST['_token'], $_SESSION['_token']) || $_POST['_token'] !== $_SESSION['_token']) {
        die('不正なアクセスです。');
    }
   
$name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');

function userInformation($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$name = userInformation($_POST['name'] ?? '');
$age = userInformation($_POST['age'] ?? '');
$gender = userInformation($_POST['gender'] ?? '');
$content = userInformation($_POST['content'] ?? '');
$request = userInformation($_POST['request'] ?? '');
$display_flg =userInformation($_POST['display_flg'] ?? '0'); 

$errors = [];

if ($name === '') {
    $errors[] = 'お名前を入力してください。';
    
}
if (!in_array($age, ['1','2','3','4','5','6','7'], true)) {
    $errors[] = '年齢を正しく選択してください。';
    
}
if (!in_array($gender, ['1', '2'], true)) {
    $errors[] = '性別を正しく選択してください。';
}
if ($content === '') {
    $errors[] = 'お問い合わせ内容を入力してください。';
}

$errors = [];

if (empty($_POST['name'])) {
  $errors['name'] = 'この項目は必須です。';
  } 
elseif (mb_strlen($_POST['name']) > 30) {
  $errors['name'] = '30文字以内で入力してください。';
}

if (empty($_POST['age']) || !in_array($_POST['age'], ['1','2','3','4','5','6','7'], true)) {
    $errors['age'] = '値が不正です。';
}

if (empty($_POST['gender']) || !in_array($_POST['gender'], ['1', '2'], true)) {
    $errors['gender'] = '値が不正です。';
}

if (empty($_POST['content'])) {
  $errors['content'] = 'この項目は必須です。';
  }
elseif (mb_strlen($_POST['content']) > 1000) {
  $errors['content'] = '1000文字以内で入力してください。';
}

if (mb_strlen($_POST['request'] ?? '') > 1000) {
    $errors['request'] = '1000文字以内で入力してください。';
}

if ($display_flg === '1') {
    $displayText = '問い合わせを公開する';
    $displayClass = 'display-red';
} else {
    $displayText = '問い合わせを公開しない';
    $displayClass = 'display-black';
}

if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  header('Location: input.php#inquiry_link');
  exit;
}

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$ageLabels = [
    '1' => '20歳未満',
    '2' => '20~29歳',
    '3' => '30~39歳',
    '4' => '40~49歳',
    '5' => '50~59歳',
    '6' => '60~69歳',
    '7' => '70歳以上'
];
$ageText = $ageLabels[$age] ?? '未選択';

if ($gender === '1') {
    $genderText = '男性';
} elseif ($gender === '2') {
    $genderText = '女性';
} else {
    $genderText = '未選択';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ - 確認</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
  <div class="inquiry">
    <form id="main_form" method="post" action="complete.php">
      <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['_token'], ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="name" value="<?= h($name) ?>">
      <input type="hidden" name="age" value="<?= h($age) ?>">
      <input type="hidden" name="gender" value="<?= h($gender) ?>">
      <input type="hidden" name="content" value="<?= h($content) ?>">
      <input type="hidden" name="request" value="<?= h($request) ?>">
      <input type="hidden" name="display_flg" value="<?= h($display_flg) ?>">

      <div class="form_contents">

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= $name ?></p>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">
            <p><?= $ageText ?></p>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <p><?= $genderText ?></p>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= nl2br($content) ?></p>
          </div>
        </div>
      
        <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">ご要望</strong>
            </div>
            <div class="form_content">
               <p class="long_text"><?= nl2br($request) ?></p>
            </div>
        </div>
      </div>

      <div class="box-container">
            <div class="inner-box">   
           <p class="displayText <?= $displayClass ?>"><?= $displayText ?></p>
          </div>
       </div>
      
         <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

          <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick=history.back() value="戻る">
          </div>
        </form>
      </div>
  </body>
</html>