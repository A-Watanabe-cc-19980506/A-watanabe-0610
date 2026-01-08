<?php
session_start();

/* 年齢の選択肢　*/
$ages = ['20歳未満', '20〜29歳', '30〜39歳', '40〜49歳', '50〜59歳', '60〜69歳', '70歳以上'];

/* 入力値取得 */
$name    = $_POST['name']    ?? '';
$age     = $_POST['age']     ?? '';
$gender  = $_POST['gender']  ?? '';
$content = $_POST['content'] ?? '';

/* エラー */
$errors = [];

/* 以下バリデーション */

/* お名前 */
if ($name === '') {
  $errors['name'] = 'お名前は必須です。';
} elseif (mb_strlen($name) > 30) {
  $errors['name'] = 'お名前は30文字以内で入力してください。';
}

/* 年齢 */
if ($age === '' || !in_array($age, $ages, true)) {
  $errors['age'] = 'ご年齢を正しく選択してください。';
}

/* 性別 */
if ($gender === '') {
  $errors['gender'] = '性別は必須です。';
}

/* お問い合わせ内容 */
if ($content === '') {
  $errors['content'] = 'お問い合わせ内容は必須です。';
} elseif (mb_strlen($content) > 1000) {
  $errors['content'] = 'お問い合わせ内容は1000文字以内で入力してください。';
}

/* エラーがあったら入力画面へ戻す */
if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['old'] = [
    'name'    => $name,
    'age'     => $age,
    'gender'  => $gender,
    'content' => $content,
  ];
  header('Location: php_work.php#inquiry');
  exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-確認</title>
  <link rel="stylesheet" href="../phpwork/php_work.css">
</head>
<body>

<div class="inquiry">
<form id="main_form" action="complete.php" method="post">

  <div class="form_contents">

    <!-- 名前 -->
    <div class="form_row">
      <div class="form_item">
        <strong class="form_item_text">お名前</strong>
      </div>
      <div class="form_content">
        <input type="hidden" name="name"
          value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
        <p class="long_text">
          <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
        </p>
      </div>
    </div>

    <!-- 年齢 -->
    <div class="form_row">
      <div class="form_item">
        <strong class="form_item_text">ご年齢</strong>
      </div>
      <div class="form_content">
        <input type="hidden" name="age"
          value="<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>">
        <p><?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    </div>

    <!-- 性別 -->
    <div class="form_row">
      <div class="form_item">
        <strong class="form_item_text">性別</strong>
      </div>
      <div class="form_content">
        <input type="hidden" name="gender"
          value="<?= htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') ?>">
        <p><?= $gender === '1' ? '男性' : '女性' ?></p>
      </div>
    </div>

    <!-- 問い合わせ -->
    <div class="form_row">
      <div class="form_item">
        <strong class="form_item_text">お問い合わせ内容</strong>
      </div>
      <div class="form_content">
        <input type="hidden" name="content"
          value="<?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?>">
        <p class="long_text">
          <?= nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')) ?>
        </p>
      </div>
    </div>

  </div>

  <p class="confirm_text">
    上記の内容でお間違いなければ、送信ボタンを押してください。
  </p>

  <div class="button_div">
    <input class="form_button" type="submit" value="送信">
    <input class="form_button" type="button"
           onclick="history.back()" value="戻る">
  </div>

</form>
</div>

</body>
</html>
