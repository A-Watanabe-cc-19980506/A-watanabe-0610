<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}

if (!isset($_POST['_token'], $_SESSION['_token']) || $_POST['_token'] !== $_SESSION['_token']) {
    die('不正なアクセスです。');
}

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$form = [
    'name' => $_POST['name'] ?? '',
    'age' => $_POST['age'] ?? '',
    'gender' => $_POST['gender'] ?? '',
    'content' => $_POST['content'] ?? '',
    'request' => $_POST['request'] ?? '',
    'display_flg' => $_POST['display_flg'] ?? '0',
];

$errors = [];

if (empty($form['name'])) {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($form['name']) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

if (!in_array($form['age'], ['1','2','3','4','5','6','7'], true)) {
    $errors['age'] = '年齢を正しく選択してください。';
}

if (!in_array($form['gender'], ['1', '2'], true)) {
    $errors['gender'] = '性別を正しく選択してください。';
}

if (empty($form['content'])) {
    $errors['content'] = 'お問い合わせ内容を入力してください。';
} elseif (mb_strlen($form['content']) > 1000) {
    $errors['content'] = '1000文字以内で入力してください。';
}

if (mb_strlen($form['request']) > 1000) {
    $errors['request'] = '1000文字以内で入力してください。';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $form;
    header('Location: input.php#inquiry_link');
    exit;
}

$_SESSION['form_data'] = $form;

$ageLabels = [
    '1' => '20歳未満', '2' => '20~29歳', '3' => '30~39歳',
    '4' => '40~49歳', '5' => '50~59歳', '6' => '60~69歳', '7' => '70歳以上'
];
$ageText = $ageLabels[$form['age']] ?? '未選択';
$genderText = $form['gender'] === '1' ? '男性' : '女性';
$displayText = $form['display_flg'] === '1' ? '問い合わせを公開する' : '問い合わせを公開しない';
$displayClass = $form['display_flg'] === '1' ? 'display-red' : 'display-black';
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
      <input type="hidden" name="_token" value="<?= h($_SESSION['_token']) ?>">
      
      <div class="form_contents">

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= h($form['name']) ?></p>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">
            <p><?= h($ageText) ?></p>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <p><?= h($genderText) ?></p>
          </div>
        </div>

        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= nl2br(h($form['content'])) ?></p>
          </div>
        </div>
      
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご要望</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= nl2br(h($form['request'])) ?></p>
          </div>
        </div>
      </div>

      <div class="box-container">
        <div class="inner-box">   
          <p class="displayText <?= $displayClass ?>"><?= h($displayText) ?></p>
        </div>
      </div>
      
      <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

      <div class="button_div">
        <input class="form_button" type="submit" value="送信">
        <input class="form_button" type="button" onclick="history.back()" value="戻る">
      </div>
    </form>
  </div>
</body>
</html>