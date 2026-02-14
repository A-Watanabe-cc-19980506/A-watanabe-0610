<?php

//　HTMLエスケープ
function h($str) {
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$name    = trim($_POST['name'] ?? '');
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$content = trim($_POST['content'] ?? '');

$errors = [];

// バリデーション
if ($name === '') {
  $errors[] = 'お名前は必須です。';
} elseif (mb_strlen($name) > 30) {
  $errors[] = 'お名前は30文字以内で入力してください。';
}

if ($age === '') {
  $errors[] = 'ご年齢は必須です。';
}

if ($gender === '') {
  $errors[] = '性別は必須です。';
}

if ($content === '') {
  $errors[] = 'お問い合わせ内容は必須です。';
} elseif (mb_strlen($content) > 1000) {
  $errors[] = 'お問い合わせ内容は1000文字以内で入力してください。';
}

// 年齢（配列）
$ages = [
  '1' => '20歳未満',
  '2' => '20〜29歳',
  '3' => '30〜39歳',
  '4' => '40〜49歳',
  '5' => '50〜59歳',
  '6' => '60〜69歳',
  '7' => '70歳以上'
];

//　性別
$genderText = $gender === '1' ? '男性' : '女性';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <link rel="stylesheet" href="work.css">
  <meta charset="UTF-8">
  <title>確認画面</title>
</head>
<body>
<h2>確認画面</h2>

<?php if ($errors): ?>
  <ul>
    <?php foreach ($errors as $error): ?>
      <li style="color:red;"><?php echo h($error); ?></li>
    <?php endforeach; ?>
  </ul>
  <a href="work_html.php">戻る</a>
<?php else: ?>
  <form id="preview_form" action="work_html.php" method="post">
  <table>
    <tr>
      <th>お名前</th>
      <td><?php echo h($name); ?></td>
    </tr>
    <tr>
      <th>ご年齢</th>
      <td><?php echo h($ages[$age]); ?></td>
    </tr>
    <tr>
      <th>性別</th>
      <td><?php echo h($genderText); ?></td>
    </tr>
    <tr>
      <th>内容</th>
      <td><?php echo nl2br(h($content)); ?></td>
    </tr>
  </table>

  <!-- 値を保持する -->
    <input type="hidden" name="name" value="<?php echo h($name); ?>">
    <input type="hidden" name="age" value="<?php echo h($age); ?>">
    <input type="hidden" name="gender" value="<?php echo h($gender); ?>">
    <input type="hidden" name="content" value="<?php echo h($content); ?>">

    <br>
    <button type="submit">戻る</button>
  </form>
<?php endif; ?>
</body>
</html>
