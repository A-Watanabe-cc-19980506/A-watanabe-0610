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

$age_item = [
    "1" => "20歳未満",
    "2" => "20~29歳",
    "3" => "30~39歳",
    "4" => "40~49歳",
    "5" => "50~59歳",
    "6" => "60~69歳",
    "7" => "70歳以上"
];

$gender_item = [
        1 => "男性",
        2 => "女性"
];

$age = $_POST["age"];
$gender = $_POST["gender"];

// ワンタイムトークンの一致を確認
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    // トークンが一致しなかった場合
    die('お問い合わせの送信に失敗しました');
  }
?>

<head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <div class="check_all">
        <!--ここからメインセクション3　お問い合わせ-->
        <form action="completion.php" method="POST" class="contact-all_container">
            <div class="contact-all_wraper">
                <table class="contact_form">
                    <!--名前-->
                    <tr class="sp_check_item">
                        <td class="contact_item contact_item_check">
                            <strong>お名前</strong>
                        </td>
                        <td class="contact_body middle">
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
                        <td class="contact_body middle">
                            <p class="font">
                                <?php
                                    echo $age_item[$age];
                                ?>
                            </p>
                        </td>
                    </tr>
                    <!--性別-->
                    <tr>
                        <td class="contact_item contact_item_check">
                            <strong>性別</strong>
                        </td>
                        <td class="contact_body middle">
                            <p class="font">
                                <?php
                                    echo $gender_item[$gender];
                                ?>
                            </p>
                        </td>
                    </tr>
                    <!--お問い合わせ内容-->
                    <tr>
                        <td class="contact_item contact_item_check">
                            <strong>お問い合わせ内容</strong>
                        </td>
                        <td class="contact_body middle">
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
</div>
</body>