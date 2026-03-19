<?php

session_start();

$display_val = !empty($_POST['display_flg']) ? 1 : 0;
$_SESSION['display_flg'] = $display_val;

if (!empty($_POST['display_flg'])) {
    $message = "問い合わせを公開する";
    $color = "red";
} else {
    $message = "問い合わせを公開しない";
    $color = "black";
}

///入力があった場合、一旦セッションに保存
$_SESSION['name'] = $_POST['name'] ?? '';

$_SESSION['age'] = $_POST['age'] ?? '';

$_SESSION['gender'] = $_POST['gender'] ?? ''; ///空だったら値が入らない

$_SESSION['content'] = $_POST['content'] ?? '';

$_SESSION['request'] = $_POST['request'] ?? '';

$errors = [];

if (!($_SERVER["REQUEST_METHOD"] == "POST")) {
    header('Location:./index.php');
    exit();
}
// 必須項目の確認
if (empty($_POST['name'])) {
    $errors['name'] = 'この項目は必須です。';
} elseif (30 < mb_strlen($_POST['name'], 'UTF-8')) {
    $errors['name'] = '30文字以内で入力してください。';
}

if (empty($_POST['age'])) {
    $errors['age'] = 'この項目は必須です。';
}

if (empty($_POST['gender'])) {
    $errors['gender'] = 'この項目は必須です。';
}

if (empty($_POST['content'])) {
    $errors['content'] = 'この項目は必須です。';
} elseif (1000 < mb_strlen($_POST['content'], 'UTF-8')) {
    $errors['content'] = '1000文字以内で入力してください。';
}

if (empty($_POST['request'])) {
    $errors['request'] = 'この項目は必須です。';
} elseif (1000 < mb_strlen($_POST['request'], 'UTF-8')) {
    $errors['request'] = '1000文字以内で入力してください。';
}

///エラーメッセージが存在していたら(確認をする)、入力画面にリダイレクトするコード記述
if (!empty($errors)) {
    ///エラーメッセージをセッションに入れる
    $_SESSION['errors'] = $errors;
    $_SESSION['old_input'] = $_POST;  ///入力保持
    header('Location:./index.php#inquiry_link');
    exit();
}

// エスケープ処理用関数
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<html>

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work2.css">
    <title>お問い合わせ確認</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </meta>
</head>

<body>
    <div class="inquiry">
        <form id="main_form" method="post" action="complete.php">
            <div class="form_contents">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                    <p> <?php echo h($_POST['name']); ?></p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <p><?php
                        $age_options = [
                            "1" => '20歳未満',
                            "2" => '20~29歳',
                            "3" => '30~39歳',
                            "4" => '40~49歳',
                            "5" => '50~59歳',
                            "6" => '60~69歳',
                            "7" => '70歳以上'
                        ];
                        $age_value = isset($_POST['age']) ? $_POST['age'] : '';
                        echo isset($age_options[$age_value]) ? h($age_options[$age_value]) : ''; ?></p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <p><?php
                        $gender_options = [
                            1 => '男性',
                            2 => '女性'
                        ];
                        $gender_value = isset($_POST['gender']) ? (int) $_POST['gender'] : 0;
                        echo isset($gender_options[$gender_value]) ? h($gender_options[$gender_value]) : ''; ?></p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <p><?php echo h($_POST['content']); ?></p>
                    </div>
                </div>
                <div class="form_row" style="border-bottom: 1px solid silver;">
                <div class="form_item">
                <strong class="form_item_text">ご要望</strong>
                </div>
                <div class="form_content">
                <p><?php echo h($_POST['request']); ?></p>
                </div>
                </div>
                <p style="color: <?php echo $color; ?>; font-family: Serif; text-align: center;">
                <?php echo h($message); ?>
                </p>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <button class="form_button" type="submit" name="submit" value="送信">送信</button>
                <button class="form_button" type="button" onclick="history.back()">戻る</button>
            </div>
    </div>
    </form>
    </div>
</body>

</html>