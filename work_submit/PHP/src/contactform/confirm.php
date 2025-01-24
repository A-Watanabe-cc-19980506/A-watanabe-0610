<?php
session_start(); // セッション開始
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contactform/contact.php');
    exit;
}

$_SESSION['form_data']['gender'] = $_POST['gender'];
// 単一選択が未選択の場合のエラーメッセージ
if (empty($_POST['gender'])) {
    $_SESSION['error']['gender'] = "この項目は必須です。";
}

$_SESSION['form_data']['age'] = $_POST['age'];

$_SESSION['form_data']['name'] = $_POST['name'];
if (empty($_POST['name'])) {
    $_SESSION['error']['name'] = "この項目は必須です。";
} elseif (mb_strlen($_POST['name']) > 30) {
    // 最大文字数エラー
    $_SESSION['error']['name'] = "30文字以内で入力してください。";
}

// お問い合わせ内容の入力値をセッションに保存
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // inquiry のバリデーション
    if (empty($_POST['inquiry'])) {
        $_SESSION['error']['inquiry'] = "この項目は必須です。";
        header('Location: /contactform/contact.php');
        exit;
    } elseif (mb_strlen($_POST['inquiry']) > 1000) {
        // 最大文字数エラー
        $_SESSION['error']['inquiry'] = "1000文字以内で入力してください。";
        header('Location: /contactform/contact.php');
        exit;
    }
}



// TODO: POST以外で確認画面に遷移したら、入力画面にリダイレクト

if (!empty($_SESSION['error']['name']) || (!empty($_SESSION['error']['inquiry'])) || !empty($_SESSION['error']['gender'])) {
    header('Location: /contactform/contact.php');
    // TODO: 文字数バリデーション

    // MEMO: $_SESSIONは確認画面から入力画面に値を引き継げる
    // バリデーションエラー
    // →入力画面にリダイレクトして、入力値をもう一度表示して、エラーメッセージを表示する
    // →じゃあ、$_SESSIONに何を詰めてあげたら便利？
    // ・フォームの入力内容
    // ・エラーメッセージ

    // 氏名が未入力：「氏名は必須です」てください」

    // 問い合わせが未入力：「問い合わせは必須です」
    // 問
    // 氏名が長すぎ：「氏名は30文字以内で入力しい合わせが長すぎ：「問い合わせは1,000文字以内で入力してください」



}

$form_name = $_SESSION['form_data']['name'];
$form_inquiry = $_SESSION['form_data']['inquiry'];
$form_gender = $_SESSION['form_data']['gender'];
$selected_age = $_SESSION['form_data']['age'];
$error_name = $_SESSION['error']['name'];
$error_inquiry = $_SESSION['error']['inquiry'];
$error_gender = $_SESSION['error']['gender'];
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