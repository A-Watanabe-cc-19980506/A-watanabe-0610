<?php
require_once '../app/functions.php';
// セッション再開
session_start();

// 直接遷移してきた場合、「トップ画面」にリダイレクト
if (!($_SERVER["REQUEST_METHOD"] == "POST")) {
    header('Location:./top.php');
    exit();
}

// POST送信されたデータを格納
$name = checkSpace($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = checkSpace($_POST['content'] ?? '');

// セッションに保存
$_SESSION['name'] = $name;
$_SESSION['age'] = $age;
$_SESSION['gender'] = $gender;
$_SESSION['content'] = $content;

// エラーメッセージ初期化
$errors = [];

// 必須項目の確認
if (empty($name)) {
    $errors['name'] = 'この項目は必須です。';
} elseif (30 < mb_strlen($_POST['name'], 'UTF-8')) {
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
} elseif (1000 < mb_strlen($_POST['content'], 'UTF-8')) {
    $errors['content'] = '1000文字以内で入力してください。';
}

///エラーメッセージが存在していたら(確認をする)、入力画面にリダイレクトするコード記述
if (!empty($errors)) {
    ///エラーメッセージをセッションに入れる
    $_SESSION['errors'] = $errors;
    $_SESSION['inputInquiry'] = $_POST;  ///入力保持
    header('Location:./top.php#inquiry_link');
    exit();
}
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
        <form id="main_form" method="post" action="complete.php">
            <div class="form_contents">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <?= $name ?>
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
                        <?= $content ?>
                    </div>
                </div>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <button class="form_button" type="submit" name="submit" value="送信">送信</button>
                <button class="form_button" type="button" onclick="history.back()">戻る</button>
            </div>
        </form>
    </div>
</body>
</html>