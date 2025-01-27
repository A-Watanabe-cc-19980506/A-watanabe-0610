<?php
session_start(); // セッション開始
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contactform/contact.php');
    exit;
}

$_SESSION['form_data']['gender'] = $_POST['gender'];
$allowed_genders = ['男性', '女性'];
if (empty($_POST['gender'])) {
    $_SESSION['error']['gender'] = "この項目は必須です。";
} elseif (!in_array($_POST['gender'], $allowed_genders, true)) {
    $_SESSION['error']['gender'] = "値が不正です。";
}

$_SESSION['form_data']['age'] = $_POST['age'];

$allowed_ages = [
    "20歳未満",
    "20～29歳",
    "30～39歳",
    "40～49歳",
    "50～59歳",
    "60～69歳",
    "70歳以上",
];

// 不正な値を検出する条件
if (empty($_POST['age'])) {
    $_SESSION['error']['age'] = "この項目は必須です。";
} elseif (!in_array($_POST['age'], $allowed_ages, true)) {
    $_SESSION['error']['age'] = "値が不正です。";
}


$_SESSION['form_data']['name'] = $_POST['name'];
if (empty($_POST['name'])) {
    $_SESSION['error']['name'] = "この項目は必須です。";
} elseif (mb_strlen($_POST['name']) > 30) {
    // 最大文字数エラー
    $_SESSION['error']['name'] = "30文字以内で入力してください。";
}



// お問い合わせ内容の入力値をセッションに保存


// inquiry のバリデーション
if (empty($_POST['inquiry'])) {
    $_SESSION['error']['inquiry'] = "この項目は必須です。";
    header('Location: /contactform/contact.php#inquiry');
} elseif (mb_strlen($_POST['inquiry']) > 1000) {
    // 最大文字数エラー
    $_SESSION['error']['inquiry'] = "1000文字以内で入力してください。";
    header('Location: /contactform/contact.php#inquiry');
    exit;
}


$_SESSION['form_data']['inquiry'] = $_POST['inquiry'];


// TODO: POST以外で確認画面に遷移したら、入力画面にリダイレクト

if (!empty($_SESSION['error'])) {
    header('Location: /contactform/contact.php#inquiry');
}

?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>お問い合わせ-確認</title>
</head>


<body>
    <table class="fruits_contact_table confirm_table">
        <form method="post" action="/contactform/thanks.php">
            <tbody>
                <tr class="table_tr">
                    <th class="font_change table_th confirm_th">
                        お名前
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['name']); ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        ご年齢
                    </th>
                    <td class="table_td">
                        <?php echo (string) $_POST['age']; ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        性別
                    </th>
                    <td class="table_td">
                        <?php echo (string) $_POST['gender']; ?>

                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        お問い合わせ内容
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['inquiry']); ?>
                    </td>
                </tr>
            </tbody>
    </table>
    <div class="confirm">
        <p class="font_change confirm_txt">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <input type="submit" value="送信" class="confirm_btn"><button type="button" onclick="history.back()" class="confirm_btn">戻る</button>
        </form>
    </div>
</body>

</html>