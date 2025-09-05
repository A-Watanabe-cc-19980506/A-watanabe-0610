<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php'); //POST以外ならリダイレクト
    exit();
}

$old = $_SESSION['form'] ?? [];
$content = $old['content'] ?? '';

$name = $_SESSION['form_data']['name'];
$age = $_SESSION['form_data']['age'];
$gender = $_SESSION['form_data']['gender'];
$content = $_SESSION['form_data']['content'];
$request = $_POST['request'] ?? '';
$display_flg = $_POST['display_flg'] ?? '0';

function loadConfig($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['old'] = $_POST;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // データ取得
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $content = $_POST['content'] ?? '';

    // バリデーション
    // 名前
    if (empty($name)) {
        $errors['name'] = 'この項目は必須です。';
    } elseif (mb_strlen($name) > 30) {
        $errors['name'] = '30文字以内で入力してください。';
    }

    //　年齢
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
    $gender_label = '';
    if ($gender === '1') {
        $gender_label = '男性';
    } elseif ($gender === '2') {
        $gender_label = '女性';
    }

    if ($gender !== '1' && $gender !== '2') {
        $errors['gender'] = 'この項目は必須です。';
    }

    //お問い合わせ
    if (empty($content)) {
        $errors['content'] = 'この項目は必須です。';
    } elseif (mb_strlen($content) > 1000) {
        $errors['content'] = '1000文字以内にしてください。';
    }

    // エラーがあればセッションに保存して戻る
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: work.php#inquiry_link');
        exit;
    }
    $_SESSION['form_data'] = $_POST;
} else {
    // 前のデータをセッションから復元
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);

    $old_data = $_SESSION['form_data'] ?? [];
    unset($_SESSION['form_data']);

    $name = $old_data['name'] ?? '';
    $age = $old_data['age'] ?? '';
    $gender = $old_data['gender'] ?? '';
    $content = $old_data['content'] ?? '';
    $request = $old_data['request'] ?? ''; 
    $display_flg = $old_data['display_flg'] ?? '0'; 
}
?>

<!-- HTML -->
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
                            <li><?= loadConfig($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- 名前 -->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お名前</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= loadConfig($name) ?></p>
                </div>
            </div>

            <!-- 年齢 -->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご年齢</strong>
                </div>
                <div class="form_content">
                    <p><?= loadConfig($age) ?></p>
                </div>
            </div>

            <!-- 性別 -->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <p><?= loadConfig($gender_label) ?></p>
                </div>
            </div>

            <!-- 問い合わせ -->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <p class="long_text"><?= loadConfig($content) ?></p>
                </div>
            </div>

        </div>
        <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
            <input class="form_button" type="submit" value="送信">
            <input class="form_button" type="button" onclick="history.back()" value="戻る">
        </div>
    </form>
</body>

</html>