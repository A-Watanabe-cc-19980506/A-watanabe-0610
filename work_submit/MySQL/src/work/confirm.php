<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$message = trim($_POST['message'] ?? '');
$request = trim($_POST['request'] ?? '');
$display_flg = $_POST['display_flg'] ?? '';


$_SESSION['old'] = $_POST;
$errors = [];

$ages = [
    '1' => '20歳未満',
    '2' => '20~29歳',
    '3' => '30~39歳',
    '4' => '40~49歳',
    '5' => '50~59歳',
    '6' => '60~69歳',
    '7' => '70歳以上'
];

if ($name === '') {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

if (!array_key_exists($age, $ages)) {
    $errors['age'] = '値が不正です。';
}

if (!in_array($gender, ['1', '2'], true)) {
    $errors['gender'] = 'この項目は必須です。';
}

if ($message === '') {
    $errors['message'] = 'この項目は必須です。';
} elseif (mb_strlen($message) > 1000) {
    $errors['message'] = '1000文字以内で入力してください。';
}

if (mb_strlen($request) > 1000) {
    $errors['request'] = '1000文字以内で入力してください。';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: work.php#contact');
    exit;
}

$_SESSION['form'] = $_POST;

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <div id="main_form">
        <div class="form_area">
            <!-- 名前 -->
            <div class="form_row">
                <div class="form_item">
                    <span>お名前</span>
                </div>
                <div class="form_content">
                    <p><?= htmlspecialchars($name, ENT_QUOTES) ?></p>
                </div>
            </div>
            <!-- 年齢 -->
            <div class="form_row">
                <div class="form_item">
                    <span>ご年齢</span>
                </div>
                <div class="form_content">
                    <p><?= htmlspecialchars($ages[$age] ?? '', ENT_QUOTES) ?></p>
                </div>
            </div>
            <!-- 性別 -->
            <div class="form_row">
                <div class="form_item">
                    <span>性別</span>
                </div>
                <div class="form_content">
                    <p><?= htmlspecialchars($gender === '1' ? '男性' : ($gender === '2' ? '女性' : ''), ENT_QUOTES) ?></p>
                </div>
            </div>
            <!-- お問い合わせ -->
            <div class="form_row confirm_row">
                <div class="form_item">
                    <span>お問い合わせ内容</span>
                </div>
                <div class="form_content confirm_textarea">
                    <p><?= nl2br(htmlspecialchars($message, ENT_QUOTES)) ?></p>
                </div>
            </div>
            <!-- ご要望 -->
            <div class="form_row confirm_row">
                <div class="form_item">
                    <span>ご要望</span>
                </div>
                <div class="form_content confirm_textarea">
                    <p><?= nl2br(htmlspecialchars($request, ENT_QUOTES)) ?></p>
                </div>
            </div>
        </div>
        <div class="public_notice">
            <?php if ($display_flg === '1'): ?>
                <p class="on">問い合わせを公開する</p>
            <?php else: ?>
                <p class="off">問い合わせを公開しない</p>
            <?php endif; ?>
        </div>
        <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div confirm_button">
            <form action="complete.php" method="post">
                <input class="form_button" type="submit" value="送信">
            </form>
            <form action="work.php#contact" method="post">
                <input class="form_button" type="submit" value="戻る">
            </form>
        </div>
    </div>
</body>

</html>