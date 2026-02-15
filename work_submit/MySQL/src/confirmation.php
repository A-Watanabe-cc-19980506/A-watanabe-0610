<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


$form = $_SESSION['form'];

$ageOption = [
    "1" => '20歳未満',
    "2" => '20~29歳',
    "3" => '30~39歳',
    "4" => '40~49歳',
    "5" => '50~59歳',
    "6" => '60~69歳',
    "7" => '70歳以上'
];

$errors = $_SESSION['errors'] ?? [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $form['name'] = trim($_POST['name'] ?? '');
        $form['age'] = (int)$_POST['age'] ?? 0;
        $form['sex'] = $_POST['sex'] ?? '';
        $form['inquiry'] = trim($_POST['inquiry'] ?? '');
        $form['request'] = trim($_POST['request'] ?? '');
        $form['public_flg']=$_POST['public_flg'] ?? '0';

        // バリデーション
        $errors = [];

        if ($form['name'] === '') {
            $errors['name'] = 'この項目は必須です。';
        } elseif (mb_strlen($form['name'], 'UTF-8') > 30) {
            $errors['name'] = 'この項目は30文字以内で入力してください。';
        }

        if ($form['age'] === 0) {
            $errors['age'] = 'この項目は必須です。';
        }

        if ($form['sex'] === '') {
            $errors['sex'] = 'この項目は必須です。';
        }

        if ($form['inquiry'] === '') {
            $errors['inquiry'] = 'この項目は必須です。';
        } elseif (mb_strlen($form['inquiry'], 'UTF-8') > 1000) {
            $errors['inquiry'] = 'この項目は1000文字以内で入力してください。';
        }

        if (mb_strlen($form['request'], 'UTF-8') > 1000){
            $errors['request'] = 'この項目は1000文字以内で入力してください。';
        }

        // セッションに保存
        $_SESSION['form'] = $form;

        // 分岐
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: index.php#section03');
            exit;
        }

        $token = bin2hex(random_bytes(16));
        $_SESSION['submit_token'] = $token;
}
$ageLabel = $ageOption[$form['age']] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sql_work02.css">
    <title>お問い合わせ-確認</title>
</head>
<body>
<section class="contact_section">
    <div class="contact_container">
        <form class="form_container" action="completed.php" method="post">
            <input type="hidden" name="submit_token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form_row">
                <div class="form_item">
                    <p class="form_item_text">お名前</p>
                </div>
                <div class="form_content">
                    <?= htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <p class="form_item_text">ご年齢</p>
                </div>
                <div class="form_content">
                    <?= htmlspecialchars($ageLabel, ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <p class="form_item_text">性別</p>
                </div>
                <div class="form_content">
                    <?= htmlspecialchars($form['sex'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
            <div class="form_row inquiry_row">
                <div class="form_item">
                    <p class="form_item_text">お問い合わせ内容</p>
                </div>
                <div class="form_content">
                    <?= nl2br(htmlspecialchars($form['inquiry'], ENT_QUOTES, 'UTF-8')) ?>
                </div>
            </div>
            <div class="form_row request_row">
                <div class="form_item">
                    <p class="form_item_text">ご要望</p>
                </div>
                <div class="form_content">
                    <?= nl2br(htmlspecialchars($form['request'], ENT_QUOTES, 'UTF-8')) ?>
                </div>
            </div>
            <div class="checkbox_content">
                <div class="checkbox_form">
                    <?php
                        if ($form['public_flg'] == '1') {
                    ?>
                    <p class="checkbox_text is-public">お問い合わせを公開する</p>
                    <?php
                        } else {
                    ?>
                    <p class="checkbox_text is-private">お問い合わせを公開しない</p>
                    <?php
                        }
                    ?>
                </div>
            </div>
            <p class="check_text">上記内容で間違いなければ、送信ボタンを押してください。</p>
            <div class="submit_button">
                <input type="submit" value="送信">
                <button type="submit" form="backForm">戻る</button>
            </div>
        </form>
        <form id="backForm" action="index.php#section03" method="get"></form>
</section>
</body>
</html>
