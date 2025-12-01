<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$age     = $_POST['age'] ?? '';
$gender  = $_POST['gender'] ?? '';
$message = trim($_POST['message'] ?? '');
$display_flg = $_POST['display_flg'] ?? 0;
$request = trim($_POST['request'] ?? '');

$ages = [
    1 => "20歳未満",
    2 => "20〜29歳",
    3 => "30〜39歳",
    4 => "40〜49歳",
    5 => "50〜59歳",
    6 => "60〜69歳",
    7 => "70歳以上"
];

$genders = [
    1 => "男性",
    2 => "女性"
];

$age_label    = $ages[intval($age)] ?? '';
$gender_label = $genders[$gender] ?? '';

$_SESSION['post_data'] = $_POST;

$errors = [];

// --- バリデーション ---
if ($name === '') {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

$valid_ages = ['1', '2', '3', '4', '5', '6', '7'];

if ($age === '') {
    $errors['age'] = 'この項目は必須です。';
} elseif (!in_array($age, $valid_ages, true)) {
    $errors['age'] = '値が不正です。';
}

$valid_gender = ['1', '2'];

if ($gender === '') {
    $errors['gender'] = 'この項目は必須です。';
} elseif (!in_array($gender, $valid_gender, true)) {
    $errors['gender'] = '値が不正です。';
}

if ($message === '') {
    $errors['message'] = 'この項目は必須です。';
} elseif (mb_strlen($message) > 1000) {
    $errors['message'] = '1000文字以内で入力してください。';
}

if (mb_strlen($request) > 1000) {
    $errors['request'] = 'ご要望は1000文字以内で入力してください。';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: work.php#inquiry_link');
    exit;
}

$display_flg = $_POST['display_flg'] ?? '0';
$display_label = ($display_flg === '1') ? '問い合わせ内容を公開する' : '問い合わせ内容を公開しない';
$display_color = ($display_flg === '1') ? 'red' : 'black';

$_SESSION['form_data'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'message' => $message,
    'request' => $request,
    'display_flg' => $display_flg
];

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="confirm.css">
    <title>確認画面</title>
</head>

<body>
    <form action="complete.php" method="post">
        <!-- お名前 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">お名前</strong>
            </div>
            <div class="form_content">
                <p class="confirm_text"><?= htmlspecialchars($name, ENT_QUOTES) ?></p>
            </div>
        </div>

        <!-- ご年齢 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">ご年齢</strong>
            </div>
            <div class="form_content">
                <p class="confirm_text"><?= htmlspecialchars($age_label ?? '', ENT_QUOTES) ?></p>
            </div>
        </div>

        <!-- 性別 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content">
                <p class="confirm_text"><?= htmlspecialchars($gender_label ?? '', ENT_QUOTES) ?></p>
            </div>
        </div>

        <!-- お問い合わせ内容 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">お問い合わせ内容</strong>
            </div>
            <div class="form_content">
                <p class="confirm_text"><?= nl2br(htmlspecialchars($message, ENT_QUOTES)) ?></p>
            </div>
        </div>

        <div class="form_row">
            <div class="form_item last_row">
                <strong class="form_item_text">ご要望</strong>
            </div>
            <div class="form_content last_row">
                <p class="confirm_text"><?= nl2br(htmlspecialchars($request, ENT_QUOTES)) ?></p>
            </div>
        </div>

        <p style="font-family: Serif; text-align: center; color: <?= $display_color ?>;">
            <?= htmlspecialchars($display_label, ENT_QUOTES) ?>
        </p>

        <p class="confirm_notice">
            上記の内容でお間違いなければ、送信ボタンを押してください。
        </p>


        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>
    </form>

    <?php
    unset($_SESSION['old'], $_SESSION['errors']);
    ?>
</body>

</html>