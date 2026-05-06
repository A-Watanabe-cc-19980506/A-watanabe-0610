<?php
session_start();
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
  header('Location: work.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
  header('Location: work.php');
  exit;
}
$_SESSION['form'] = $_POST;
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = $_POST['display_flg'] ?? '';
// 1行あたりの文字数を設定
$contents = wordwrap($content, 115, "\n", true);
$requests = wordwrap($request, 115, "\n", true);
$ages = [
  1 => '20歳未満',
  2 => '20~29歳',
  3 => '30~39歳',
  4 => '40~49歳',
  5 => '50~59歳',
  6 => '60~69歳',
  7 => '70歳以上'
];
$genders = [
  1 => '男性',
  2 => '女性'
];
$display_flgs = [
  0 => '問い合わせを公開しない',
  1 => '問い合わせを公開する'
];
$errors = [];
if (empty($name)) {
  $errors['name'] = "この項目は必須です。";
} elseif (mb_strlen($name) > 30) {
  $errors['name'] = '名前は30文字以内で入力してください。';
}
if (empty($age)) {
  $errors['age'] = 'この項目は必須です。';
}
if (empty($gender)) {
  $errors['gender'] = 'この項目は必須です。';
}
if (empty($content)) {
  $errors['content'] = "この項目は必須です。";
} elseif (mb_strlen($content) > 1000) {
  $errors['content'] = '1000文字以内で入力してください。';
}
if (empty($request)) {
  $errors['request'] = "この項目は必須です。";
} elseif (mb_strlen($request) > 1000) {
  $errors['request'] = '1000文字以内で入力してください。';
}
if (!empty($errors)) {
  $_SESSION['error'] = $errors;
  header('Location: work.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <title>お問い合わせ‐確認</title>
  <link rel="stylesheet" href="work.css">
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
            <p><?php echo htmlspecialchars("$name"); ?></p>
          </div>
        </div>
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">
            <p><?php echo htmlspecialchars($ages[$age] ?? ''); ?></p>
          </div>
        </div>
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <p><?php echo htmlspecialchars($genders[$gender] ?? ''); ?></p>
          </div>
        </div>
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_textareas">
            <p class="narrow-line"><?php echo htmlspecialchars($content); ?></p>
          </div>
        </div>
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご要望</strong>
          </div>
          <div class="form_textareas">
            <p class="narrow-line"><?php echo htmlspecialchars($request); ?></p>
          </div>
        </div>
      </div>
  </div>
  <div class="dis">
    <p class="<?= ($display_flg == 1) ? 'red_text' : '' ?>">
      <?php echo htmlspecialchars($display_flgs[$display_flg] ?? ''); ?>
    </p>
  </div>
  <div>
    <h2 class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</h2>
  </div>
  <div class="button_div">
    <input type="hidden" name="name" value="<?= htmlspecialchars($name) ?>">
    <input type="hidden" name="age" value="<?= htmlspecialchars($age) ?>">
    <input type="hidden" name="gender" value="<?= htmlspecialchars($gender) ?>">
    <input type="hidden" name="content" value="<?= htmlspecialchars($content) ?>">
    <input type="hidden" name="request" value="<?= htmlspecialchars($request) ?>">
    <input type="hidden" name="display_flg" value="<?= htmlspecialchars($display_flg) ?>">
    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <input class="form_button" type="submit" value="送信">
    <input class="form_button" type="button" onclick="history.back()" value="戻る">
  </div>
  </form>
</body>

</html>