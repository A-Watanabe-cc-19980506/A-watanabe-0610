<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$name    = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$age     = htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8');
$gender  = htmlspecialchars($_POST['gender'], ENT_QUOTES, 'UTF-8');
$content = htmlspecialchars($_POST['content'], ENT_QUOTES, 'UTF-8');
$request    = htmlspecialchars($_POST['request'], ENT_QUOTES, 'UTF-8');
$is_public = isset($_POST['display_flg']);


$_SESSION['form'] = [
    'name'    => $name,
    'age'     => $age,
    'gender'  => $gender,
    'content' => $content,
    'request' => $request,
];

$errors = [];

$ageList = [
    1 => "20歳未満",
    2 => "20~29歳",
    3 => "30~39歳",
    4 => "40~49歳",
    5 => "50~59歳",
    6 => "60~69歳",
    7 => "70歳以上"
];

$genderList = [
    1 => "男性",
    2 => "女性"
];

$errors = [];

$name = trim($_POST['name']);

if ($name === '' || mb_strlen($name, 'UTF-8') > 30) {
    $errors['name'] = 'この項目は必須です。';
}


if (empty($_POST['gender'])) {
    $errors['gender'] = 'この項目は必須です。';
}


if (empty(trim($_POST['content']))) {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($_POST['content'], 'UTF-8') > 1000) {
    $errors['content'] = '1000文字以内で入力してください。';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: work.php#inquiry_link');
    exit;
}


?>
<html>
  <head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="confirm.css">
  </head>

  <body>
    <div class="inquiry">

     <form id="main_form" method="post" action="complete.php">

        <input type="hidden" name="name" value="<?= $name ?>">
        <input type="hidden" name="age" value="<?= $age ?>">
        <input type="hidden" name="gender" value="<?= $gender ?>">
        <input type="hidden" name="content" value="<?= $content ?>">
        <input type="hidden" name="request" value="<?= $request ?>">
        <?php if ($is_public): ?>
          <input type="hidden" name="display_flg" value="1">
        <?php endif; ?>
            
        <!-- 名前 -->
        <div class="form_row">
          <div class="form_item"><strong class="form_item_text">お名前</strong></div>
          <div class="form_content">
            <p class="long_text"><?= $name ?></p>
          </div>
        </div>

        <!-- 年齢 -->
        <div class="form_row">
          <div class="form_item"><strong class="form_item_text">ご年齢</strong></div>
          <div class="form_content">
            <p><?= $ageList[$age] ?></p>
          </div>
        </div>

        <!-- 性別 -->
        <div class="form_row">
          <div class="form_item"><strong class="form_item_text">性別</strong></div>
          <div class="form_content">
            <p><?= $genderList[$gender] ?></p>
          </div>
        </div>

        <!-- 問い合わせ -->
        <div class="form_row">
          <div class="form_item"><strong class="form_item_text">お問い合わせ内容</strong></div>
          <div class="form_content">
            <p class="long_text"><?= nl2br($content) ?></p>
          </div>
        </div>

        <!-- ご要望 -->
        <div class="form_row last">
          <div class="form_item"><strong class="form_item_text">ご要望</strong></div>
          <div class="form_content">
           <p class="long_text"><?= nl2br($request) ?></p>
          </div>
        </div>

        <!-- 公開設定 -->
        <p class="footer_text <?= $is_public ? 'red_text' : '' ?>">
        <?= $is_public ? '問い合わせを公開する' : '問い合わせを公開しない' ?>

        <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

        <div class="button_div">
          <input class="form_button" type="submit" value="送信">
          <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>

      </form>
    </div>
  </body>
</html>
