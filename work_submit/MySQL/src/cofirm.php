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
    unset($_SESSION["value"]["request"]);
    unset($_SESSION["value"]["display_flg"]);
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
function gender($gender)
{
    $text = array("男性", "女性");
    $post_gender = $text[$gender - 1];
    if (!isset($text[$gender - 1])) {
        $_SESSION["error"]["gender"] = "値が不正です。";
        del();
        header("Location:work.php#inquiry_link");
        exit;
    }
    return $post_gender;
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
    if (mb_strlen($_POST["request"], 'UTF-8') > 1000) {
        $_SESSION["error"]["request"] = "ご要望は1000文字以内で入力してください。";
        $retern = true;
    }
    if ($retern) {
        del();
        header("Location:work.php#inquiry_link");
        exit;
    }
}

function req()
{
    if ($_POST["display_flg"] == 0) {
        echo "<p style=\"font-family: Serif; text-align: center;\">問い合わせを公開しない</p>";
    } else {
        echo "<p style=\"font-family: Serif; color: red; text-align: center;\">問い合わせを公開する</p>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    value("name", $_POST["name"]);
    value("age", $_POST["age"]);
    value("gender", $_POST["gender"]);
    value("content", $_POST["content"]);
    value("request", $_POST["request"]);
    $_SESSION['Registration'] = true;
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
gender($_POST["gender"]);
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
                        <input type="hidden" name="name" value=<?php echo $_SESSION["value"]["name"] ?>>
                        <?php echo '<p class="long_text">' . $_SESSION["value"]["name"] . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="age" value=<?php echo $_SESSION["value"]["age"] ?>>
                        <?php echo '<p>' . age($_POST["age"]) . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="gender" value=<?php echo $_SESSION["value"]["gender"] ?>>
                        <?php echo '<p>' . gender($_POST["gender"]) . '</p>'; ?>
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
                <div class="form_row" style="border-bottom: 1px solid silver;">
                    <div class="form_item">
                        <strong class="form_item_text">ご要望</strong>
                    </div>
                    <duv class="form_content">
                        <input type="hidden" name="request" value=<?php echo $_SESSION["value"]["request"] ?>>
                        <?php echo '<p class="long_text">' . $_SESSION["value"]["request"] . '</p>'; ?>
                    </duv>
                </div>
                <?php req(); ?>
                <input type="hidden" name="display_flg" value=<?php echo $_POST["display_flg"] ?>>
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