<?php
require_once '../app/functions.php';
// セッション再開
session_start();

// 直接遷移してきた場合、「トップ画面」にリダイレクト
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location:./top.php');
    exit();
}

// POST送信されたデータを格納
$name = removeSpace($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = removeSpace($_POST['content'] ?? '');
$request = removeSpace($_POST['request'] ?? '');
$displayFlg = $_POST['display_flg'] ?? '';

// エラーメッセージ初期化
$errors = [];
// 入力チェック
if (empty($name)) {
    $errors['name'] = 'この項目は必須です。';
} elseif (30 < mb_strlen($name, 'UTF-8')) {
    $errors['name'] = '30文字以内で入力してください。';
}

if (empty($age)) {
    $errors['age'] = 'この項目は必須です。';
}

if (empty($gender)) {
    $errors['gender'] = 'この項目は必須です。';
}

if (empty($content)) {
    $errors['content'] = 'この項目は必須です。';
} elseif (1000 < mb_strlen($content, 'UTF-8')) {
    $errors['content'] = '1000文字以内で入力してください。';
}

if (mb_strlen($request, 'UTF-8') > 1000) {
    $errors['request'] = '1000文字以内で入力してください。';
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    header('Location:./top.php#inquiry_link');
    exit();
}

$_SESSION['inputInquiry'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'content' => $content,
    'request' => $request,
    'display_flg' => $displayFlg
];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../css/confirm.css">
    <title>お問い合わせ確認</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </meta>
</head>
<body>
    <div class="inquiry">
        <form id="main_form" method="POST" action="./complete.php">
            <div class="form_contents">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <?= h($name) ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <?= $age ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <?= $gender ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <?= nl2br(h($content)) ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <div class="form_content">
                        <?= nl2br(h($request)) ?>
                    </div>
                </div>
            </div>
            <p class="<?= $displayFlg === '1' ? 'display_flg_red' : 'display_flg' ?>">
                <?= $displayFlg === '1' ? '問い合わせを公開する' : '問い合わせを公開しない' ?>
            </p>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <button class="form_button" type="submit" name="submit" value="送信">送信</button>
            </div>
        </form>
        <form action="./top.php" method="POST">
            <button class="form_button" type="submit">戻る</button>
        </form>
    </div>
</body>
</html>