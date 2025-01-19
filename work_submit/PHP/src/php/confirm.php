<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>お問い合わせ-確認</title>
</head>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // フィールドの定義と検証ルール
    $fields = [
        "name" => [
            "label" => "お名前",
            "max_length" => 30,
            "required" => true,
        ],
        "inquiry" => [
            "label" => "お問い合わせ内容",
            "max_length" => 1000,
            "required" => true,
        ],
    ];

    // エラー配列を初期化
    $errors = [];

    // 入力値の検証
    foreach ($fields as $field => $rules) {
        $value = isset($_POST[$field]) ? $_POST[$field] : "";

        // 必須チェック
        if ($rules["required"] && $value === "") {
            $errors[$field] = "この項目は必須です。";
        }
        // 最大文字数チェック
        elseif (mb_strlen($value) > $rules["max_length"]) {
            $errors[$field] = $rules["max_length"] . "字以内で入力してください。";
        }
    }

    if (!empty($errors)){
        return header('/php/contact.php');
    }
   
}

?>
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