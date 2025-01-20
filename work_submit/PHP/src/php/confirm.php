<?php
session_start(); // セッション開始


if(empty($_POST['name']) || empty($_POST['inquiry'])) {
    header('Location: /php/contact.php');
  
    $error_name = $_SESSION['error']['name'] ?? '';
    $error_inquiry = $_SESSION['error']['inquiry'] ?? '';

    // フォームの入力データをセッションから取得
    $form_name = $_SESSION['form_data']['name'] ?? '';
    $form_inquiry = $_SESSION['form_data']['inquiry'] ?? '';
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
        <form method="get" action="/php/thanks.php">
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