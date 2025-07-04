<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit();
}

$name = isset($_POST['name']) ? $_POST['name'] : '';
$age = isset($_POST['age']) ? $_POST['age'] : '';
$gender = isset($_POST['gender']) ? $_POST['gender'] : '';
$question = isset($_POST['question']) ? $_POST['question'] : '';
$request = isset($_POST['request']) ? $_POST['request'] : '';

$errors = [];

$age_select = [
    "1" => "20歳未満",
    "2" => "20~29歳",
    "3" => "30~39歳",
    "4" => "40~49歳",
    "5" => "50~59歳",
    "6" => "60~69歳",
    "7" => "70歳以上"
];

if ($name === '') {
    $errors['name'] = 'この項目は必須です。';
} else if (mb_strlen($name) > 30) {
    $errors['name'] = '30文字以内で入力してください。';
}

if ($age === '') {
    $errors['age'] = 'この項目は必須です。';
} else if (!array_key_exists($age, $age_select)) {
    $errors['age'] = '値が不正です。';
}

if ($gender === '') {
    $errors['gender'] = 'この項目は必須です。';
}

if ($question === '') {
    $errors['question'] = 'この項目は必須です。';
} else if (mb_strlen($question) > 1000) {
    $errors['question'] = '1000文字以内で入力してください。';
}

$_SESSION['errors'] = $errors;
$_SESSION['old'] = $_POST;

if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $_POST;
    header("Location: work.php#inquiry_link");
    exit();
}

$_SESSION['form'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'question' => $question,
    'request' => $request,
    'display_flg' => (isset($_POST['display_flg']) && $_POST['display_flg'] === '1') ? 1 : 0
];
?>

<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="comfirm.css">
</head>

<body>
    <div class="inquiry">
        <form id="main_form" action="complete.php" method="post">
            <div class="form_contents">
                <!-- お名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <p>
                            <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <p>
                            <?= htmlspecialchars($age_select[$age], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <p>
                            <?= $gender === '1' ? '男性' : '女性'; ?>
                        </p>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <div class="long-text">
                            <?= nl2br(htmlspecialchars($question, ENT_QUOTES, 'UTF-8')); ?>
                        </div>
                    </div>
                </div>
                <!--ご要望-->
                <div class="form_row form_border">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <div class="form_content">
                        <div class="long-text">
                            <?= nl2br(htmlspecialchars($request, ENT_QUOTES, 'UTF-8')); ?>
                        </div>
                    </div>
                </div>
                <!--公開/非公開-->
                <?php
                if (!empty($_POST['display_flg'])) {
                    $release = '<p class="check_on">問い合わせを公開する</p>';
                } else {
                    $release = '<p class="check_off">問い合わせを公開しない</p>';
                };
                echo $release;
                ?>
                <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

                <div class="button_div">
                    <input type="submit" value="送信" class="send">
                    <input type="button" value="戻る" onclick="history.back()">
                </div>
            </div>
        </form>
    </div>
 </body>
 </html>