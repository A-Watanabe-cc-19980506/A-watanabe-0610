<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $valid_genders = ["男性", "女性"];
    $ages = [
        "20歳未満",
        "20～29歳",
        "30～39歳",
        "40～49歳",
        "50～59歳",
        "60～69歳",
        "70歳以上"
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
    } elseif (!in_array($_POST["age"], $ages, true)) {
        $errors["age"] = "値が不正です。";
    } else {
        $age = htmlspecialchars($_POST["age"], ENT_QUOTES);
    }

    if (!isset($_POST["gender"]) || $_POST["gender"] === "") {
        $errors["gender"] = "この項目は必須です。";
    } elseif (!in_array($_POST["gender"], $valid_genders, true)) {
        $errors["gender"] = "値が不正です。";
    } else {
        $gender = htmlspecialchars($_POST["gender"], ENT_QUOTES);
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
                    <p> <?php echo $age; ?></p>
                </div>
            </div>

            <div class="row">
                <div class="formframe">
                    <strong class="formtext">性別</strong>
                </div>
                <div class="contentbox">
                    <p> <?php echo $gender; ?></p>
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
                <p style="font-family: Serif; text-align: center; color: red;">問い合わせを公開する</p>
            <?php else: ?>
                <p style="font-family: Serif; text-align: center; color: black;">問い合わせを公開しない</p>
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
<?php $_SESSION['form_data'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'content' => $content,
    'request' => $request,
    'display_flg' => isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? 1 : 0
];
?>