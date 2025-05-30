<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php?id=#section3');
}
if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
    die('お問い合わせの送信に失敗しました');
}

$age_data = [
    '1' => "20歳未満",
    '2' => "20-29歳",
    '3' => "30-39歳",
    '4' => "40-49歳",
    '5' => "50-59歳",
    '6' => "60-69歳",
    '7' => "70歳以上"
];

if (empty($_POST['name'])) {
    $_SESSION['name_error'] = 'この項目は必須です。';
} elseif (30 < mb_strlen($_POST['name'])) {
    $_SESSION['name_error'] = '30文字以内で入力してください。';
}
if (empty($_POST['age'])) {
    $_SESSION['age_error'] = 'この項目は必須です。';
} elseif (!array_key_exists($_POST['age'], $age_data)) {
    $_SESSION['age_error'] = '値が不正です。';
}
if (empty($_POST['gender'])) {
    $_SESSION['gender_error'] = 'この項目は必須です。';
} elseif ($_POST['gender']  !== '1' && $_POST['gender'] !== '2') {
    $_SESSION['gender_error'] = '値が不正です。';
}
if (empty($_POST['contact'])) {
    $_SESSION['contact_error'] = 'この項目は必須です。';
} elseif (1000 < mb_strlen($_POST['contact'])) {
    $_SESSION['contact_error'] = '1000文字以内で入力してください。';
}
if (1000 < mb_strlen($_POST['request'])) {
    $_SESSION['request_error'] = '1000文字以内で入力してください。';
}


if (isset($_SESSION['name_error']) || isset($_SESSION['age_error']) || isset($_SESSION['gender_error']) || isset($_SESSION['contact_error']) || $_SESSION['request_error']) {
    header('Location: work.php?id=#section3');
}

if (!isset($_SESSION['name_error']) && !isset($_SESSION['age_error']) && !isset($_SESSION['gender_error']) && !isset($_SESSION['contact_error']) && !isset($_SESSION['request_error'])) {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['age'] = $_POST['age'];
    $_SESSION['gender'] = $_POST['gender'];
    $_SESSION['contact'] = $_POST['contact'];
    $_SESSION['request'] = $_POST['request'];
    $_SESSION['display_flg'] = $_POST['display_flg'];
}
?>
<html>

<head>
    <title>お問い合わせ確認</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <div class="inquiry font-serif">
        <form action="complete.php" method="post" class="width-90">
            <div class="form-display">
                <div class="width-30 color-green">
                    <p class="text-bold">お名前</p>
                </div>
                <div class="width-70">
                    <input type="hidden" name="name" value="<?php $name; ?>">
                    <p class="font-none long-text"><?php echo $_POST['name']; ?></p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green">
                    <p class="text-bold">ご年齢</p>
                </div>
                <div class="width-70">
                    <input type="hidden" name="age" value="<?php $age ?>">
                    <?php
                    $age_val = $age_data[$_POST['age']];
                    ?>
                    <p class="font-none"><?php echo $age_val; ?></p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green">
                    <p class="text-bold">性別</p>
                </div>
                <div class="width-70 gender font-none">
                    <input type="hidden" name="gender" value="<?php $_POST['gender']; ?>">
                    <p class="font-none">
                        <?php
                        if ($_POST['gender'] == '1') {
                            echo '男性';
                        } elseif ($_POST['gender'] == '2') {
                            echo '女性';
                        }
                        ?>
                    </p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green">
                    <p class="text-bold">お問い合わせ内容</p>
                </div>
                <div class="width-70">
                    <input type="hidden" name="contact" value="<?php $contact; ?>">
                    <p class="font-none long-text"><?php echo $_POST['contact']; ?></p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green border-bottom">
                    <p class="text-bold">ご要望</p>
                </div>
                <div class="width-70 border-bottom">
                    <input type="hidden" name="request" value="<?php $request; ?>">
                    <p class="font-none long-text"><?php echo $_POST['request']; ?></p>
                </div>
            </div>
            <div>
                <input type="hidden" name="display_flg" value="<?php $display_flg; ?>">
                <?php
                $red = null;
                $public_check = null;
                if ($_POST['display_flg'] == 1) {
                    $red = 'color:red;';
                    $public_check = 'する';
                } else {
                    $public_check = 'しない';
                }
                ?>
                <p style="font-family: serif; text-align:center; <?php echo $red ?>">
                    問い合わせを公開<?php echo $public_check ?>
                </p>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="form-btn">
                <input type="submit" value="送信">
                <input type="button" onclick="location.href='./work.php?id=#section3'" value="戻る">
            </div>
        </form>
    </div>
</body>

</html>