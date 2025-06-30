<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

// 入力取得
$name = trim($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = trim($_POST['content'] ?? '');

$errors = [];

// バリデーション
// 名前
if ($name === '') {
  $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
  $errors['name'] = '30文字以内で入力してください。';
}

// 年齢
$age_labels = [
  '1' => '20歳未満',
  '2' => '20〜29歳',
  '3' => '30〜39歳',
  '4' => '40〜49歳',
  '5' => '50〜59歳',
  '6' => '60〜69歳',
  '7' => '70〜79歳',
];
if ($age === '') {
  $errors['age'] = 'この項目は必須です。';
} elseif (!isset($age_labels[$age])) {
  $errors['age'] = '値が不正です。';
}

// 性別
$gender_labels = [
  '1' => '男性',
  '2' => '女性',
];
if ($gender === '') {
  $errors['gender'] = 'この項目は必須です。';
} elseif (!isset($gender_labels[$gender])) {
  $errors['gender'] = '値が不正です。';
}


// 問い合わせ
if ($content === '') {
  $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
  $errors['content'] = '1000文字以内で入力してください。';
}

// エラーがあれば入力画面にリダイレクト
if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['old'] = compact('name', 'age', 'gender', 'content');
  header('Location: index.php#toiawase_link');
  exit;
}

// 確認用にセッション保存
$_SESSION['form_data'] = compact('name', 'age', 'gender', 'content');

$age_label = $age_labels[$age];
$gender_label = $gender_labels[$gender];
?>

<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>問い合わせ内容確認</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="work_2.css" type="text/css">
</head>

<body>
  <div class="inquiry">
    <form method="POST" action="complete.php">
      <div class="from_box">

        <!-- 名前 -->
        <div class="frame_div">
          <div class="from_item">
            <strong class="item_name">お名前</strong>
          </div>
          <div class="from_content">
            <p class="long_text"><?php echo htmlspecialchars($name, ENT_QUOTES); ?></p>
          </div>
        </div>
        <!-- 年齢 -->
        <div class="frame_div">
          <div class="from_item">
            <strong class="item_name">年齢</strong>
          </div>
          <div class="from_content">
            <p class="long_text"><?= htmlspecialchars($age_label, ENT_QUOTES) ?></p>
          </div>
        </div>
        <!-- 性別 -->
        <div class="frame_div">
          <div class="from_item">
            <strong class="item_name">性別</strong>
          </div>
          <div class="from_content">
            <p class="long_text"><?= htmlspecialchars($gender_label, ENT_QUOTES) ?></p>
          </div>
        </div>
        <!-- お問い合わせ内容 -->
        <div class="frame_div">
          <div class="from_item">
            <strong class="item_name">お問い合わせ内容</strong>
          </div>
          <div class="from_content">
            <p class="long_text"><?= nl2br(htmlspecialchars($content, ENT_QUOTES)) ?></p>
          </div>
        </div>
      </div>
      <!-- ボタン -->
      <p class="to_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button_div">
        <button type="submit" name="submit">送信</button>
        <button type="button" onclick="history.back()">戻る</button>
      </div>
    </form>
  </div>
</body>

</html>