<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $valid_genders = [
        '1' => "男性",
        '2' => "女性"
    ];
    $age_labels = [
        '0' => "20歳未満",
        '1' => "20～29歳",
        '2' => "30～39歳",
        '3' => "40～49歳",
        '4' => "50～59歳",
        '5' => "60～69歳",
        '6' => "70歳以上"
    ];

    $errors = [];
    if (empty($_POST["name"])) {
        $errors["name"] = "この項目は必須です。";
    } elseif (mb_strlen($_POST["name"]) > 30) {
        $errors["name"] = "30文字以内で入力してください。";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }
    if (!isset($_POST["age"]) || $_POST["age"] === "") {
        $errors["age"] = "この項目は必須です。";
    } else {
        $age = (string) $_POST["age"];
        if (!array_key_exists($age, $age_labels)) {
            $errors["age"] = "値が不正です。";
        } else {
            $age_label = $age_labels[$age];
        }
    }

    if (!isset($_POST["gender"]) || $_POST["gender"] === "") {
        $errors["gender"] = "この項目は必須です。";
    } elseif (!array_key_exists($_POST["gender"], $valid_genders)) {
        $errors["gender"] = "値が不正です。";
    } else {
        $gender = $_POST["gender"];
        $gender_label = htmlspecialchars($valid_genders[$gender], ENT_QUOTES);
    }

    if (empty($_POST["content"])) {
        $errors["content"] = "この項目は必須です。";
    } elseif (mb_strlen($_POST["content"]) > 1000) {
        $errors["content"] = "1000文字以内で入力してください。";
    } else {
        $content = htmlspecialchars($_POST["content"], ENT_QUOTES);
    }

    if (!empty($_POST["request"])) {
        if (mb_strlen($_POST["request"]) > 1000) {
            $errors["request"] = "1000文字以内で入力してください。";
        } else {
            $request = htmlspecialchars($_POST["request"], ENT_QUOTES);
        }
    } else {
        $request = "";
    }



    if (!empty($errors)) {
        $_SESSION["errors"] = $errors;
        $_SESSION["old"] = $_POST;
        header("Location: work.php#link");
        exit;
    }

} else {
    header("Location: work.php");
    exit;
}
?>
<?php $_SESSION['form_data'] = [
    'name' => $name,
    'age' => $age,
    'age_label' => $age_label,
    'gender' => $gender,
    'gender_label' => $gender_label,
    'content' => $content,
    'request' => $request,
    'display_flg' => isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? 1 : 0
];
?>

<html>

<head>
    <link rel="stylesheet" href="work.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-確認</title>
</head>

<body>
    <div class="inquiry">
        <div id="main_form">

            <div class="row">
                <div class="formframe">
                    <strong class="formtext">お名前</strong>
                </div>
                <div class="contentbox">
                    <p><?php echo $name; ?></p>
                </div>
            </div>

            <div class="row">
                <div class="formframe">
                    <strong class="formtext">ご年齢</strong>
                </div>
                <div class="contentbox">
                    <p> <?php echo htmlspecialchars($age_label, ENT_QUOTES); ?></p>
                </div>
            </div>

            <div class="row">
                <div class="formframe">
                    <strong class="formtext">性別</strong>
                </div>
                <div class="contentbox">
                    <p> <?php echo htmlspecialchars($gender_label, ENT_QUOTES); ?>
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="formframe">
                    <strong class="formtext">お問い合わせ内容</strong>
                </div>
                <div class="contentbox">
                    <p class="message"><?php echo $content; ?></p>
                </div>
            </div>
            <div class="row">
                <div class="formframe">
                    <strong class="formtext">ご要望</strong>
                </div>
                <div class="contentbox">
                    <p class="message"><?php echo $request; ?></p>
                </div>
            </div>
        </div>
        <div>
            <?php if (isset($_POST['display_flg']) && $_POST['display_flg'] == '1'): ?>
                <p class="openInquiry">問い合わせを公開する</p>
            <?php else: ?>
                <p class="notOpenInquiry">問い合わせを公開しない</p>
            <?php endif; ?>
            <input type="hidden" name="display_flg" value="<?= ($_POST['display_flg']) ?>">
        </div>
    </div>

    <form action="complete.php" method="post" id="main_form">


        <p class="send_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button">
            <input type="submit" value="送信" class="formbutton">

    </form>
    <input type="button" value="戻る" onclick="history.back();" class="formbutton">
    </div>

</body>

</html>
