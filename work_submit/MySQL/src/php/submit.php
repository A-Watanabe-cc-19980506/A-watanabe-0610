<?php
session_start();

// POST以外のリクエストはリダイレクトする
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit();
}

// フォームデータを取得
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';
$request = $_POST['request'] ?? '';
$display_flg = $_POST['display_flg'] ?? '0';

// エラーを格納する配列を初期化
$errors = [];

// バリデーション
// 名前
if (empty($name)) {
    $errors['name'] = 'この項目は必須です。';
} elseif (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

// 年齢
$ageOptions = [
    '20歳未満',
    '20歳~29歳',
    '30歳~39歳',
    '40歳~49歳',
    '50歳~59歳',
    '60歳~69歳',
    '70歳以上'
];
if (empty($age) || !in_array($age, $ageOptions)) {
    $errors['age'] = '値が不正です。';
}

// 性別
if ($gender !== '1' && $gender !== '2') {
    $errors['gender'] = 'この項目は必須です。';
}

// お問い合わせ内容
if (empty($content)) {
    $errors['content'] = 'この項目は必須です。';
} elseif (mb_strlen($content) > 1000) {
    $errors['content'] = '1000文字以内にしてください。';
}

// ご要望
if (mb_strlen($request) > 1000) {
    $errors['request'] = '1000文字以内にしてください。';
}

// エラーがあればセッションに保存して入力ページに戻る
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    // 古い入力値をセッションに保存
    $_SESSION['form_data'] = $_POST;
    header('Location: work.php#inquiry_link');
    exit;
}

// エラーがなければ、フォームデータをセッションに保存して確認画面へ進む
$_SESSION['form_data'] = $_POST;

// 性別のラベルを準備
$gender_label = ($gender === '1') ? '男性' : (($gender === '2') ? '女性' : '');

// functions.phpを読み込む
require_once('functions.php');
?>

<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <title>お問い合わせ-確認</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="submit.css" />
</head>

<body>
    <form action="complete.php" method="post">
        <div class="form_contents">
            <?php if (!empty($errors)): ?>
                <div class="errors">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= h($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お名前</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= h($name) ?></p>
                </div>
            </div>
            <input type="hidden" name="name" value="<?= h($name) ?>">

            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご年齢</strong>
                </div>
                <div class="form_content">
                    <p><?= h($age) ?></p>
                </div>
            </div>
            <input type="hidden" name="age" value="<?= h($age) ?>">

            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <p><?= h($gender_label) ?></p>
                </div>
            </div>
            <input type="hidden" name="gender" value="<?= h($gender) ?>">

            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= h($content) ?></p>
                </div>
            </div>
            <input type="hidden" name="content" value="<?= h($content) ?>">

            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご要望</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= h($request) ?></p>
                </div>
            </div>
            <div class=".red-text-center">
                
                <?php if ($display_flg == '1'): ?>
                    <p class="public-text">問い合わせを公開する</p>
                <?php endif; ?>
            </div>
        </div>
        <input type="hidden" name="request" value="<?= h($request) ?>">
        <input type="hidden" name="display_flg" value="<?= h($display_flg) ?>">

        <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>
    </form>
</body>

</html>