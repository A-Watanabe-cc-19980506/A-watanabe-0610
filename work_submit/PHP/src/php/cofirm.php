<?php
session_start();
function error_msg($key, $message)
{
    if (empty($_POST[$key])) {
        $_SESSION["error"][$key] = $message;
    }
}
function value($key, $value)
{
    $_SESSION["value"][$key] = $value;
}
function del()
{
    unset($_SESSION["value"]["name"]);
    unset($_SESSION["value"]["age"]);
    unset($_SESSION["value"]["gender"]);
    unset($_SESSION["value"]["content"]);
}
function age($age)
{
    $text = array("20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上");
    $post_age = $text[$age - 1];
    if (!isset($text[$age - 1])) {
        $_SESSION["error"]["age"] = "値が不正です。";
        del();
        header("Location:work.php#inquiry_link");
        exit;
    }
    return $post_age;
}
function long_text()
{
    $retern = false;
    if (mb_strlen($_POST["name"], 'UTF-8') > 30) {
        $_SESSION["error"]["name"] = "30文字以内で入力してください。";
        $retern = true;
    }
    if (mb_strlen($_POST["content"], 'UTF-8') > 1000) {
        $_SESSION["error"]["content"] = "1000文字以内で入力してください。";
        $retern = true;
    }
    if ($retern) {
        del();
        header("Location:work.php#inquiry_link");
        exit;
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    value("name", $_POST["name"]);
    value("age", $_POST["age"]);
    value("gender", $_POST["gender"]);
    value("content", $_POST["content"]);
} else {
    header("Location:work.php");
    exit;
}
error_msg("name", "この項目は必須です。");
error_msg("age", "この項目は必須です。");
error_msg("gender", "この項目は必須です。");
error_msg("content", "この項目は必須です。");
long_text();
age($_POST["age"]);
if (empty($_POST["name"]) || empty($_POST["gender"]) || empty($_POST["content"]) || empty($_POST["age"])) {
    del();
    header("Location:work.php#inquiry_link");
    exit;
}

?>
<html>

<head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <div class="inquiry">
        <form method="post" id="main_form" action="complete.php">
            <div class="form_contents">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="name">
                        <?php echo '<p class="long_text">' . $_SESSION["value"]["name"] . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="age">
                        <?php echo '<p>' . age($_POST["age"]) . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="gender">
                        <?php echo '<p>' . $_SESSION["value"]["gender"] . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="content" value=<?php echo $_SESSION["value"]["content"] ?>>
                        <?php echo '<p class="long_text">' . $_SESSION["value"]["content"] . '</p>'; ?>
                    </div>
                </div>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
                <input class="form_button" type="button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
</body>

</html>