<?php
//セッションを開始
session_start();

//バリデーションリセット
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $_SESSION = array();
  header('Location: form.php');
  exit;
}

$_SESSION['flash'] = [];

//名前のバリデーション
$name = trim($_POST['name'] ?? '');
if ($name === '') {
  $_SESSION['flash']['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
  $_SESSION['flash']['name'] = '30文字以内で入力してください。';
}

//年齢のバリデーション
$age = $_POST['age'] ?? '';
if ($age === '') {
  $_SESSION['flash']['age'] = 'この項目は必須です。';
} elseif (!ctype_digit((string)$age) || $age <= 0 || $age >= 8) {
  $_SESSION['flash']['age'] = '値が不正です。';
}

//性別のバリデーション
$gender = $_POST['gender'] ?? '';
if ($gender === '') {
  $_SESSION['flash']['gender'] = 'この項目は必須です。';
} elseif (!in_array($gender, ['1', '2'], true)) {
  $_SESSION['flash']['gender'] = '値が不正です。';
}

//お問い合わのバリデーション
$contact = trim($_POST['contact'] ?? '');
if ($contact === '') {
  $_SESSION['flash']['contact'] = 'この項目は必須です。';
} elseif (mb_strlen($contact) > 1000) {
  $_SESSION['flash']['contact'] = '1000文字以内で入力してください。';
}

if (!empty($_SESSION['flash'])) {
  // 入力値を保持
  $_SESSION['original'] = [
    'name'       => $name,
    'age'        => $age,
    'gender'     => $gender,
    'contact'    => $contact,
  ];

  // 入力画面（form.php）に戻す
  header('Location: form.php');
  exit;
}

//ワンタイムトークンの一致を確認
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
  die('お問い合わせの返信に失敗しました');
}

//言語設定を日本語にする
mb_language("Japanese");

//文字エンコーディングをUTF-8にする
mb_internal_encoding("UTF-8");

//戻るボタン使用時のストック
$fields = ['name', 'age', 'gender', 'contact'];

foreach ($fields as $field) {
  if (isset($_POST[$field])) {
    $_SESSION['original'][$field] = $_POST[$field];
  }
}

// 完了画面のワンタイムトークン生成
$toke_byte = openssl_random_pseudo_bytes(16);
$csrf_token = bin2hex($toke_byte);

// 完了画面のトークンをセッションに保存
$_SESSION['csrf_token'] = $csrf_token;
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="work.css">
  <title>お問い合わせ-確認</title>
</head>
<div class="inquiry_all">

  <!--お名前-->
  <div class="introduce">
    <div class="labels_div">
      <p class="lebels">お名前</p>
    </div>
    <div class="answers_text_div">
      <p class="answers_text"><?php echo $_POST['name']; ?></p>
    </div>
  </div>

  <!--年齢-->
  <div class="introduce">
    <div class="labels_div">
      <p class="lebels">ご年齢</p>
      <?php
      $age_labels = [
        1 => '20歳未満',
        2 => '20~29歳',
        3 => '30~39歳',
        4 => '40~49歳',
        5 => '50~59歳',
        6 => '60~69歳',
        7 => '70歳以上'
      ];

      $age_val = '';
      if (isset($_POST['age'], $age_labels[$_POST['age']])) {
        $age_val = $age_labels[$_POST['age']];
      }
      ?>

    </div>
    <div class="answers_text_div">
      <p class="answers_text"><?php echo $age_val; ?></p>
    </div>
  </div>

  <!--性別-->
  <div class="introduce">
    <div class="labels_div">
      <p class="lebels">性別</p>
      <?php
      $gender_labels = [
        1 => '男性',
        2 => '女性'
      ];

      $gender_val = '';
      if (isset($_POST['gender'], $gender_labels[$_POST['gender']])) {
        $gender_val = $gender_labels[$_POST['gender']];
      }
      ?>

    </div>
    <div class="answers_text_div">
      <p class="answers_text"><?php echo $gender_val; ?></p>
    </div>
  </div>

  <!--お問い合わせ内容-->
  <div class="introduce">
    <div class="contact_labels_div">
      <p class="lebels">お問い合わせ内容</p>
    </div>
    <div class="contact_text_div">
      <p class="answers_text"><?php echo $_POST["contact"]; ?></p>
    </div>
  </div>
</div>

<!--送信前の確認-->
<p class="Confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

<!--送信ボタン-->
<div class="send_button_div">
  <form action="complete.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
    <input id="send_button" type="submit" value="送信">
  </form>
  <a href="form.php#inquiry_link">
    <input id="send_button" type="submit" value="戻る">
  </a>
</div>
</body>

</html>