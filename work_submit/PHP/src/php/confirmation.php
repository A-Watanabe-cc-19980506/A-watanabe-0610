<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#section03');
    exit;
}

if (empty($_SESSION['form'])) {
    header('Location: index.php#section03');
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

unset($_SESSION['errors']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $form['name'] = trim($_POST['name'] ?? '');
        $form['age'] = $_POST['age'] ?? '';
        $form['sex'] = $_POST['sex'] ?? '';
        $form['inquiry'] = trim($_POST['inquiry'] ?? '');

        // バリデーション
        $errors = [];

        if ($form['name'] === '') {
            $errors['name'] = 'この項目は必須です。';
        } elseif (mb_strlen($form['name'], 'UTF-8') > 30) {
            $errors['name'] = 'この項目は30文字以内で入力してください。';
        }

        if ($form['age'] === '') {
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

        // セッションに保存
        $_SESSION['form'] = $form;

        // 分岐
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: index.php#section03');
            exit;
        }
}
$ageLabel = $ageOption[$form['age']] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="confirmation.css">
    <title>お問い合わせ-確認</title>
</head>
<body>
<section class="contact_section">
    <div class="contact_container">
        <form class="form_container" action="completed.php" method="post">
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
            <p class="check_text">上記内容で間違いなければ、送信ボタンを押してください。</p>
            <div class="submit_button">
                <input type="submit" value="送信">
            </div>
        </form>
        <form class="form_container" action="index.php" method="post">
            <div class="submit_button">
                <input type="submit" value="戻る">
            </div>        
        </form>
</section>
</body>
</html>
