<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: php_work.php');
  exit;
}

/* 年齢の選択肢　*/
$ages = ['20歳未満', '20〜29歳', '30〜39歳', '40〜49歳', '50〜59歳', '60〜69歳', '70歳以上'];

/* 入力値取得 */
$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? 1 : 0;
/* エラー */
$errors = [];

/* 以下バリデーション */

/* お名前 */
if ($name === '') {
  $errors['name'] = 'お名前は必須です。';
} elseif (mb_strlen($name) > 30) {
  $errors['name'] = '30文字以内で入力してください。';
}

/* 年齢 */
if ($age === '' || !in_array($age, $ages, true)) {
  $errors['age'] = 'ご年齢を正しく選択してください。';
}

/* 性別 */
if ($gender === '') {
  $errors['gender'] = 'この項目は必須です。';
}

/* お問い合わせ内容 */
if ($content === '') {
  $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
  $errors['content'] = '1000文字以内で入力してください。';
}

<<<<<<< HEAD
/* ご要望 */
if ($request === '') {
  (mb_strlen($request) > 1000) {
  $errors['request'] = '1000文字以内で入力してください。';
}
}

=======
>>>>>>> submit/20251112/S_Manaka/parent
/* エラーがあったら入力画面へ戻す */
if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['old'] = [
    'name'    => $name,
    'age'     => $age,
    'gender'  => $gender,
    'content' => $content,
  ];
  header('Location: php_work.php#inquiry_link');
  exit;
}

// ★ エラーがなければ確認画面用にSESSION保存
$_SESSION['form'] = [
  'name'        => $name,
  'age'         => $age,
  'gender'      => $gender,
  'content'     => $content,
  'request'     => $request,
  'display_flg' => $display_flg,
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-確認</title>
  <link rel="stylesheet" href="php_work.css">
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
           <p><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        </div>
        <!-- 年齢 -->
        <div class="form_row">
          <div class="form_item">
           <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">
           <p><?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>
        <!-- 性別 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <p><?php echo $gender === '1' ? '男性' : '女性'; ?></p>
          </div>
        </div>
        <!-- 問い合わせ -->
        <div class="form_row">
          <div class="form_item">
           <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_content">
            <p class="long_text">
            <?php echo nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')) ?></p>
          </div>
        </div>
        <!-- ご要望　-->
<<<<<<< HEAD
       <div class="form_row">
=======
       <div class="form_row" style="border-bottom: 1px solid silver;">
>>>>>>> submit/20251112/S_Manaka/parent
          <div class="form_item">
           <strong class="form_item_text">ご要望</strong>
          </div>
          <div class="form_content">
           <p class="long_text">
           <?php echo nl2br(htmlspecialchars($request, ENT_QUOTES, 'UTF-8')) ?></p>
          </div>
        </div>
        <!-- 公開非公開 -->
         <?php if ($display_flg === 0): ?>
          <p style="font-family: Serif; text-align:center;">問い合わせを公開しない</p>
         <?php elseif ($display_flg === 1): ?>
          <p style="font-family: Serif; text-align:center; color:red;">問い合わせを公開する</p>
         <?php endif; ?>
      </div>
      <p class="check_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button_div">
        <input class="form_button" type="submit" value="送信">
        <input class="form_button" type="button" onclick="history.back()" value="戻る">
      </div>
    </form>
  </div>
</body>

</html>
