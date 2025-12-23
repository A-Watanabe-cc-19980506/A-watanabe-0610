<?php
session_start();

// POST以外だったら入力画面へ戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: HPwork.php');
    exit;
}

// フォームから送られてきた値を受け取る
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';

// 年齢・性別の正しい値・表示用
$ages = [
    '1' => '20歳未満',
    '2' => '20〜29歳',
    '3' => '30〜39歳',
    '4' => '40〜49歳',
    '5' => '50〜59歳',
    '6' => '60〜69歳',
    '7' => '70歳以上',
];

$genders = [
    '1' => '男性',
    '2' => '女性',
];

// エラー配列
$errors = [];

// ここからバリデーション設定
//名前
if ($name === '') {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = 'お名前は30文字以内で入力してください。';
}

//年齢
if ($age === '') {
    $errors['age'] = 'この項目は必須です。';
} elseif (!array_key_exists($age, $ages)) {
    $errors['age'] = '年齢の値が不正です。';
}

//性別
if ($gender === '') {
    $errors['gender'] = 'この項目は必須です。';
} elseif (!array_key_exists($gender, $genders)) {
    $errors['gender'] = '性別の値が不正です。';
}

//お問い合わせ内容
if ($content === '') {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
    $errors['content'] = 'お問い合わせ内容は1000文字以内で入力してください。';
}

//ご要望
if (mb_strlen($request) > 1000) {
    $errors['request'] = 'ご要望は1000文字以内で入力してください。';
}

// エラーがあれば入力画面に戻す
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: HPwork.php#inquiry_link');
    exit;
}

$age_label = $ages[$age];
$gender_label = $genders[$gender];
$display_flg = $_POST['display_flg'] ?? '0';

//DB保存で使うため一時保存
$_SESSION['form'] = [
    'name'        => $name,
    'age'         => $age,
    'gender'      => $gender,
    'content'     => $content,
    'request'     => $request,
    'display_flg' => $display_flg,
];

?>

<!-- ここからがっつり -->
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="HP_sql_work.css">
</head>

<body>
    <div class="inquiry">
        <form id="main_form" method="post" action="complete.php">
            <div class="form_contents">
                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <p class="long_text"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <p><?php echo htmlspecialchars($age_label, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <p><?php echo htmlspecialchars($gender_label, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <!-- お問い合わせ -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <p class="long_text"><?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <!-- ご要望 -->
                <div class="form_row form_row_bottom">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <div class="form_content">
                        <p class="long_text"><?php echo htmlspecialchars($request, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <!-- 公開/非公開 -->
                <p class="confirm_display">
                    <?php if ($display_flg == '1'): ?>
                        <span class="confirm_display_on">問い合わせを公開する</span>
                    <?php else: ?>
                        <span class="confirm_display_off">問い合わせを公開しない</span>
                    <?php endif; ?>
                </p>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
                <input class="form_button" type="button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
</body>

</html>