<?php
session_start();

// POST以外からアクセスした場合はトップにリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// POSTデータ取得
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';

// エスケープ関数
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$ages = [
    1 => '10代以下',
    2 => '20代',
    3 => '30代',
    4 => '40代',
    5 => '50代',
    6 => '60代以上'
];

$genders = [
    1 => '男性',
    2 => '女性'
];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>送信完了</title>
</head>
<body>

<h1>送信完了</h1>
<p>お問い合わせありがとうございました。</p>

<h2>送信内容の確認</h2>
<p>お名前：<?= h($name) ?></p>
<p>年齢：<?= $ages[$age] ?? '' ?></p>
<p>性別：<?= $genders[$gender] ?? '' ?></p>
<p>お問い合わせ内容：<br><?= nl2br(h($content)) ?></p>

<form action="index.php" method="get">
    <button type="submit">トップへ戻る</button>
</form>

</body>
</html>