<?php
session_start();

$name = trim($_POST['name'] ?? '');
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = trim($_POST['content'] ?? '');
$request = trim($_POST['request'] ?? '');
$display_flg = isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? '1' : '0';


$age_list = [
    1 => '20歳未満',
    2 => '20歳~29歳',
    3 => '30歳~39歳',
    4 => '40歳~49歳',
    5 => '50歳~59歳',
    6 => '60歳~69歳',
    7 => '70歳以上',
];
$gender_list = [
    1 => '男性',
    2 => '女性',
];

$age_label = $age_list[$form['age']];
$gender_label = $gender_list[$form['gender']];

$_SESSION['form'] = compact('name', 'age', 'gender', 'content', 'request', 'display_flg');

$errors = [];

if ($name === '') {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

$valid_ages = ['1', '2', '3', '4', '5', '6', '7'];
if (!in_array($age, $valid_ages, true)) {
    $errors['age'] = "値が不正です。";
}


if (!in_array($gender, ['1', '2'], true)) {
    $errors['gender'] = "この項目は必須です。";
}

if ($content === '') {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
    $errors['content'] = '1000文字以内で入力してください。';
}

if (mb_strlen($request) > 1000) {
    $errors['request'] = 'ご要望は1000文字以内で入力してください。';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['form'] = compact('name','age','gender','content','request','display_flg');
    header('Location: work.php#inquiry_section');
    exit;
}

$form = $_SESSION['form'];
?>

<html>

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <!--確認画面-->
    <!--入力画面-->
    <form id="main_form" action="work_complete.php" method="post">
        <div class="form_contents">
            <!--名前-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お名前</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= htmlspecialchars($form['name'], ENT_QUOTES) ?></p>
                </div>
            </div>
            <!--年齢-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">年齢</strong>
                </div>
                <div class="form_content">
                    <p><?= htmlspecialchars($age_list[$form["age"]], ENT_QUOTES) ?></p>
                </div>
            </div>
            <!--性別-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <p><?= htmlspecialchars($gender_list[$form["gender"]], ENT_QUOTES) ?></p>
                </div>
            </div>
            <!--問い合わせ-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= nl2br(htmlspecialchars($form['content'], ENT_QUOTES)) ?></p>
                </div>
            </div>
            <!--ご要望-->
            <div class="form_row" style="border-bottom: 1px solid silver;">
                <div class="form_item">
                    <strong class="form_item_text">ご要望</strong>
                </div>
                <dix class="form_content">
                    <p class="long_text"><?= nl2br(htmlspecialchars($form['request'], ENT_QUOTES)) ?></p>
            </div>
        </div>
        <!--公開/非公開-->
        <?php if (isset($_POST['display_flg']) && $_POST['display_flg'] === '1'): ?>
            <p style="font-family: serif; color: red; text-align: center;">問い合わせを公開する</p>
        <?php else: ?>
            <p style="font-family: serif; color: black; text-align: center;">問い合わせを公開しない</p>
        <?php endif; ?>
        </div>
        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>
    </form>
</body>

</html>