<?php
session_start();

// POSTデータ取得
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';

// エスケープ（セキュリティ）
function h($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// 年齢配列（index.phpと同じ）
$ages = [
    1 => '10代以下',
    2 => '20代',
    3 => '30代',
    4 => '40代',
    5 => '50代',
    6 => '60代以上'
];

// 性別配列
$genders = [
    1 => '男性',
    2 => '女性'
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>確認画面</title>
</head>

<body>

<h1>入力内容確認</h1>

<p>お名前：<?= h($name) ?></p>

<p>年齢：<?= $ages[$age] ?? '' ?></p>

<p>性別：<?= $genders[$gender] ?? '' ?></p>

<p>お問い合わせ内容：<br>
<?= nl2br(h($content)) ?>
</p>

<form action="complete.php" method="post">

<input type="hidden" name="name" value="<?= h($name) ?>">
<input type="hidden" name="age" value="<?= h($age) ?>">
<input type="hidden" name="gender" value="<?= h($gender) ?>">
<input type="hidden" name="content" value="<?= h($content) ?>">

<button type="submit">送信</button>

</form>

<form action="index.php" method="post">
<button type="submit">戻る</button>
</form>

</body>
</html>