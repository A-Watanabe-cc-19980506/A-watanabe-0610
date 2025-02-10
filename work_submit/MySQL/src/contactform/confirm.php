<?php
session_start(); // セッション開始
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contactform/contact.php');
    exit;
}

$allowed_genders = ['1', '2'];
if (empty($_POST['gender'])) {
    $_SESSION['error']['gender'] = "この項目は必須です。";
} elseif (!in_array($_POST['gender'], $allowed_genders, true)) {
    $_SESSION['error']['gender'] = "値が不正です。";
}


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

// name のバリデーション
if (empty($_POST['name'])) {
    $_SESSION['error']['name'] = "この項目は必須です。";
} elseif (mb_strlen($_POST['name']) > 30) {
    // 最大文字数エラー
    $_SESSION['error']['name'] = "30文字以内で入力してください。";
}



// question のバリデーション
if (empty($_POST['question'])) {
    $_SESSION['error']['question'] = "この項目は必須です。";
} elseif (mb_strlen($_POST['question']) > 1000) {
    // 最大文字数エラー
    $_SESSION['error']['question'] = "1000文字以内で入力してください。";
}

// エラーが出たら、リダイレクト
if (!empty($_SESSION['error'])) {
    header('Location: /contactform/contact.php#question');
}

$display_flg = isset($_POST['display_flg']) ? 1 : 0; // 未チェックなら0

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
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($_POST['name']); ?>">
            <input type="hidden" name="age" value="<?php echo htmlspecialchars($_POST['age']); ?>">
            <input type="hidden" name="gender" value="<?php echo htmlspecialchars($_POST['gender']); ?>">
            <input type="hidden" name="question" value="<?php echo htmlspecialchars($_POST['question']); ?>">
            <input type="hidden" name="request" value="<?php echo htmlspecialchars($_POST['request']); ?>">
            <input type="hidden" name="display_flg" value="<?php echo $_POST['display_flg']; ?>">
            <tbody>
                <tr class="table_tr">
                    <th class="font_change table_th_confirm confirm_th">
                        お名前
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['name']); ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th_confirm">
                        ご年齢
                    </th>
                    <td class="table_td">
                        <?php echo (string) $_POST['age']; ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th_confirm">
                        性別
                    </th>
                    <td class="table_td">
                        <?php
                        echo $_POST['gender'] == 1 ? '男性' : '女性';
                        ?>

                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        お問い合わせ内容
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['question']); ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        ご要望
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['request']); ?>
                    </td>
                </tr>
            </tbody>
    </table>
    <?php
    if ($display_flg === 1) {
        echo '<span class="public_request font_change">問い合わせを公開する</span>';
    } else {
        echo '<span class="private_request font_change">問い合わせを公開しない</span>';
    }
    ?>
    <div class="confirm">
        <p class="font_change confirm_txt">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <input type="submit" value="送信" class="confirm_btn"><button type="button" onclick="history.back()" class="confirm_btn">戻る</button>
        </form>
    </div>
</body>

</html>