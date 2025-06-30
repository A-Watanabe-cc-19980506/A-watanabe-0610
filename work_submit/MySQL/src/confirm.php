<?php
session_start();

try {
    require_once 'db_connect.php';

    if (!isset($pdo)) {
        throw new Exception('データベース接続オブジェクトが初期化されていません');
    }

    $pdo->query('SELECT 1');

    $_SESSION['db_connected'] = true;
    
} catch (Exception $e) {
    error_log('データベース接続エラー: ' . $e->getMessage());
    $_SESSION['db_connected'] = false;
    $_SESSION['db_error'] = $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

if (!isset($_POST['token'], $_SESSION['token']) || $_POST['token'] !== $_SESSION['token']) {
    $_SESSION['errors'] = ['csrf' => '不正なリクエストです。'];
    header('Location: work.php#inquiry_link');
    exit;
}

$errors = [];
$old = [];

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? 1 : 0;

$old = compact('name', 'age', 'gender', 'content', 'request', 'display_flg');

if ($name === '') {
    $errors['name'] = '名前は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

$ageOptions = [
    '1' => '20歳未満',
    '2' => '20〜29歳',
    '3' => '30〜39歳',
    '4' => '40〜49歳',
    '5' => '50〜59歳',
    '6' => '60〜69歳',
    '7' => '70歳以上'
];

$validAges = ['1', '2', '3', '4', '5', '6', '7'];
if (!in_array($age, $validAges, true)) {
    $errors['age'] = '年齢を選択してください。';
}

if (!in_array($gender, ['1', '2'], true)) {
    $errors['gender'] = 'この項目は必須です。';
}

if ($content === '') {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
    $errors['content'] = '1000文字以内で入力してください。';
}

if ($request === '') {
    $errors['request'] = 'ご要望は必須です。';
} elseif (mb_strlen($request) > 1000) {
    $errors['request'] = '1000文字以内で入力してください。';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: work.php#inquiry_link');
    exit;
}

$_SESSION['confirm_data'] = $old;
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="work.css">
    <title>確認画面</title>
  </head>
  <body>
    <div class="inquiry">
      <div class="form_gate">
        <div class="form_row form_frame_1">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
            <div class="confirm_content">
              <?= htmlspecialchars($name) ?>
            </div>
        </div>
        <div class="form_row form_frame_2">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
            <div class="confirm_content">
              <?= htmlspecialchars($ageOptions[$age] ?? '未選択') ?>
            </div>
        </div>
        <div class="form_row form_frame_3">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
            <div class="confirm_content">
              <?= $gender === '1' ? '男性' : ($gender === '2' ? '女性' : '未選択') ?>
            </div>
        </div>
        <div class="form_row form_frame_4">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="confirm_textarea">
              <?= htmlspecialchars($content) ?>
          </div>
        </div>
        <div class="form_row form_frame_5">
          <div class="form_item">
            <strong class="form_item_text">ご要望</strong>
          </div>
            <div class="confirm_textarea">
              <?= htmlspecialchars($request) ?>
            </div>
        </div>
        <div class="display_status <?= $display_flg ? 'public' : 'private' ?>">
          <?= $display_flg ? 'お問い合わせを公開する' : 'お問い合わせを公開しない' ?>
        </div>
      </div>
      <p class="confirm_text_2">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button_wrap">
        <form action="finish.php" method="post">
          <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES) ?>">
          <input type="hidden" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES) ?>">
          <input type="hidden" name="age" value="<?= htmlspecialchars($age, ENT_QUOTES) ?>">
          <input type="hidden" name="gender" value="<?= htmlspecialchars($gender, ENT_QUOTES) ?>">
          <input type="hidden" name="content" value="<?= htmlspecialchars($content, ENT_QUOTES) ?>">
          <input type="hidden" name="request" value="<?= htmlspecialchars($request, ENT_QUOTES) ?>">
          <?php if ($display_flg): ?>
            <input type="hidden" name="display_flg" value="1">
          <?php endif; ?>
          <button type="submit" class="form_button_2">送信</button>
        </form>
        <form action="work.php#inquiry_link" method="get">
          <button type="submit" class="form_button_2">戻る</button>
        </form>
      </div>
    </div>
  </body>
</html>