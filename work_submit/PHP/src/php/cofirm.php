<?php
session_start();
function flash($name)
{
    if (empty($_POST[$name])) {
        $_SESSION[$name] = TRUE;
    }
}
function age($age)
{
    $text = array("20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上");
    $post_age = $text[$age - 1];
    if (!isset($text[$age - 1])) {
        $_SESSION['error_age'] = TRUE;
        header("Location:work.php#inquiry_link");
        exit;
    }
    return $post_age;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $age = age($_POST["age"]);
    $gender = $_POST["gender"];
    $content = $_POST["content"];
} else {
    header("Location:work.php");
    exit;
}
if (empty($_POST["name"]) || empty($_POST["gender"]) || empty($_POST["content"]) || empty($_POST["age"])) {
    flash("name");
    flash("age");
    flash("gender");
    flash("content");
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
                        <?php echo '<p class="long_text">' . $name . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="age">
                        <?php echo '<p>' . $age . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="gender">
                        <?php echo '<p>' . $gender . '</p>'; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="content">
                        <?php echo '<p class="long_text">' . $content . '</p>'; ?>
                    </div>
                </div>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
                <input class="form_button" type="button" onclick="history.back()" value="戻る">
            </div>
        </form>
</body>

</html>