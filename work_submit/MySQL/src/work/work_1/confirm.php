<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: work.php");
    exit;
}

if (empty($_POST["name"])) {
    $_SESSION['error_name'] = "この項目は必須です。";
    $error_name = $_SESSION['error_name'];
    header("Location: work.php");
}
if (mb_strlen($_POST['name']) > 30) {
    $_SESSION['error_30'] = '30文字以内で入力してください。';
    $error_30 = $_SESSION['error_30'];
    header("Location: work.php");
}

$_SESSION['session_name'] = $_POST['name'];
$session_name = $_SESSION['session_name'];

if (empty($_POST["age"])) {
    $_SESSION['error_age'] = "この項目は必須です。";
    $error_age = $_SESSION['error_age'];
    header("Location: work.php");
}
$age_list = [1, 2, 3, 4, 5, 6, 7, 8];
if (!empty($_POST['age']) && !array_key_exists($_POST['age'], $age_list)) {
    $_SESSION['error_exists'] = "値が不正です。";
    $error_exists = $_SESSION['error_exists'];
    header("Location: work.php");
}

$_SESSION['session_age'] = $_POST['age'];
$session_age = $_SESSION['session_age'];

if (empty($_POST["gender"]) || $_POST['gender'] === '') {
    $_SESSION['error_gender'] = "この項目は必須です。";
    $error_gender = $_SESSION['error_gender'];
    header("Location: work.php");
}

$_SESSION['session_gender'] = $_POST['gender'];
$session_gender = $_SESSION['session_gender'];

if (empty($_POST["content"])) {
    $_SESSION['error_content'] = "この項目は必須です。";
    $error_content = $_SESSION['error_content'];
    header("Location: work.php");
}
if (mb_strlen($_POST['content']) > 1000) {
    $_SESSION['error_1000'] = '1000文字以内で入力してください。';
    $error_1000 = $_SESSION['error_1000'];
    header("Location: work.php");
}

$_SESSION['session_content'] = $_POST['content'];
$session_content = $_SESSION['session_content'];

$_SESSION['session_check'] = $_POST['check'];
$session_check = $_SESSION['session_check'];

$_SESSION['session_request'] = $_POST['content_'];
$session_request = $_SESSION['session_request'];
?>

<html>
<head>
    <title>お問い合わせ-確認</title>
    <link rel="stylesheet" href="confirm.css">
</head>
<body>
    <div class="body">
        <form id="form" action="complete.php" method="post">
            <input type="hidden" name="token">
            <div class="form_contents">
                <div class="form_row">
                    <div class="form_item">
                        <b>お名前</b>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="name" value="aaa">
                        <p class="long_text"><?php echo $_POST["name"] ?></p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <b>ご年齢</b>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="age" value="aaa">
                        <p>
                            <?php
                            $age = [
                                1 => "20歳未満",
                                2 => "20~29歳",
                                3 => "30~39歳",
                                4 => "40~49歳",
                                5 => "50~59歳",
                                6 => "60~69歳",
                                7 => "70歳以上",
                            ];
                            echo $age[$_POST["age"]];
                            ?>
                        </p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <b>性別</b>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="gender" value="aaa">
                        <p>
                            <?php
                            if ($_POST["gender"] === '1') {
                                echo '男性';
                            }
                            if ($_POST["gender"] === '2') {
                                echo '女性';
                            }
                            ?>
                        </p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <b>お問い合わせ内容</b>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="content" value="aaa">
                        <p class="long_text"><?php echo $_POST["content"] ?></p>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_items">
                        <b>ご要望</b>
                    </div>
                    <div class="form_content_">
                        <input type="hidden" name="content_" value="aaa">
                        <p class="long_text"><?php echo $_POST["content_"] ?></p>
                    </div>
                </div>
            </div>
            <p class="nocheck">
            <?php
            if ($_POST["check"] === '0') {
            echo "問い合わせを公開しない";
            }
            ?>
            </p>
            <p class="check">
            <?php
            if ($_POST["check"] === '1') {
            echo "問い合わせを公開する";
            }
            ?>
            </p>
            <p class="complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button">
                <input class="form_button" type="submit" value="送信">
                <input class="form_button" type="button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
</body>

</html>