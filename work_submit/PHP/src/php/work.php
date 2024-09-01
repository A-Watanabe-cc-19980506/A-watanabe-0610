<?php
session_start();

// エラーメッセージを格納する配列
$errors = [];

// 名前のバリデーション
if (empty($_POST['name'])) {
    $errors['name'] = "この項目は必須です。";
}

// 年齢のバリデーション
if (empty($_POST['age'])) {
    $errors['age'] = "この項目は必須です。";
}

// 性別のバリデーション
if (empty($_POST['gender'])) {
    $errors['gender'] = "この項目は必須です。";
}

// お問い合わせ内容のバリデーション
if (empty($_POST['content'])) {
    $errors['content'] = "この項目は必須です。";
}

// エラーがある場合
//!は否定　つまりerrorが空じゃない
if (!empty($errors)) {
    // エラーをセッションに保存
    $_SESSION['errors'] = $errors;
    
    // 入力データをセッションに保存
    $_SESSION['formData'] = $_POST;

    header("location:index.php#contact");
    exit();
}
?>

<head>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
    <!--ここからメインセクション3　お問い合わせ-->
    <form action="completion.php" method="POST" class="contact-all_container">
        <div class="contact-all_wraper">
            <table class="contact_form">
                <!--名前-->
                <tr>
                    <td class="contact_item contact_item_check">
                        <strong>お名前</strong>
                    </td>
                    <td class="contact_body">
                        <p class="font">
                            <?php
                                echo $_POST['name']
                            ?>
                        </p>
                    </td>
                </tr>
                <!--年齢-->
                <tr>
                    <td class="contact_item contact_item_check">
                        <strong>ご年齢</strong>
                    </td>
                    <td class="contact_body">
                        <p class="font">
                            <?php
                                echo $_POST['age']
                            ?>
                        </p>
                    </td>
                </tr>
                <!--性別-->
                <tr>
                    <td class="contact_item contact_item_check">
                        <strong>性別</strong>
                    </td>
                    <td class="contact_body">
                        <p class="font">
                            <?php
                                echo $_POST['gender']
                            ?>
                        </p>
                    </td>
                </tr>
                <!--お問い合わせ内容-->
                <tr>
                    <td class="contact_item contact_item_check">
                        <strong>お問い合わせ内容</strong>
                    </td>
                    <td class="contact_body">
                        <p class="font">
                            <?php
                                echo $_POST['content']
                            ?>
                        </p>
                    </td>
                </tr>
            </table>

            <p class="contact_text_check">
                上記の内容でお間違いなければ、送信ボタンを押してください。
            </p>
        </div><!--contact-all_wraper-->
        <div class="contact-submit_wrap">
            <input class="contact-submit" type="submit" value="送信"><input class="contact-submit" type="button" onclick="history.back()" value="戻る">
        </div>
    </form>
</body>