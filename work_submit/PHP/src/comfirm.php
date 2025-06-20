<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /php/work.php');
    exit();
}

$name = isset($_POST['name']) ? $_POST['name'] : '';
$age = isset($_POST['age']) ? $_POST['age'] : '';
$gender = isset($_POST['gender']) ? $_POST['gender'] : '';
$content = isset($_POST['content']) ? $_POST['content'] : '';

$errors = array();

if ($name === '') {
    $errors['name'] = '名前は必須です。';
} else if (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

if ($age === '') {
    $errors['age'] = '年齢を選んでください。';
}

$ageSelect = [
    "1" => "20歳未満",
    "2" => "20~29歳",
    "3" => "30~39歳",
    "4" => "40~49歳",
    "5" => "50~59歳",
    "6" => "60~69歳",
    "7" => "70歳以上"
];

if ($gender === '') {
    $errors['gender'] = '性別を選んでください。';
}

if ($content === '') {
    $errors['content'] = 'お問い合わせ内容は必須です。';
} else if (mb_strlen($content) > 1000) {
    $errors['content'] = '1000文字以内で入力してください。';
}

$_SESSION['errors'] = $errors;
$_SESSION['old'] = $_POST;

if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST;
    header("Location: work.php");
    exit();
}

$_SESSION['form'] = array(
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'content' => $content
);
?>

<!DOCTYPE html>
<head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="comfirm.css">
</head>
<body>
    <div class="inquiry">
    <form id="main_form" action="../complete.php" method="post">
    <div class="form_contents">

        <!-- お名前 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">お名前</strong>
            </div>
            <div class="form_content">
                <p><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>

        <!-- 年齢 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">ご年齢</strong>
            </div>
            <div class="form_content">
                <p><?= htmlspecialchars($ageSelect[$age], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>

        <!-- 性別 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content">
                <p><?= $gender === '1' ? '男性' : '女性'; ?></p>
                <input type="hidden" name="gender" 
                value="<?= htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>

        <!-- お問い合わせ内容 -->
        <div class="form_row">
            <div class="form_item">
                <strong class="form_item_text">お問い合わせ内容</strong>
            </div>
            <div class="form_content">
              <input type="hidden" name="content" value="<?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?>">
                <div class="long-text"><?= nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')); ?></div>
            </div>
        </div>

    </div>

    <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

    <div class="button_div">
        <input type="submit" value="送信" class="send">
        <input type="button" value="戻る" onclick="history.back()">
    </div>
</form>
