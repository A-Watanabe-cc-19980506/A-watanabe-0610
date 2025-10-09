<?php
$age = array();
$age[1] = '20歳未満';
$age[2] = '20~29歳';
$age[3] = '30~39歳';
$age[4] = '40~49歳';
$age[5] = '50~59歳';
$age[6] = '60~69歳';
$age[7] = '70歳以上';
$gender = array();
$gender[1] = '男性';
$gender[2] = '女性';
session_start();
if (isset($_POST['confirm']) && $_POST['confirm']) {
    $_SESSION['name'] = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $_SESSION['age'] = htmlspecialchars($_POST['age'], ENT_QUOTES);
    $_SESSION['gender'] = htmlspecialchars($_POST['gender'], ENT_QUOTES);
    $_SESSION['content'] = htmlspecialchars($_POST['content'], ENT_QUOTES);
    $mode = 'confirm';
} else {
    $_SESSION = array();
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $_SESSION = array();
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ-確認</title>
</head>

<body>
    <!--確認画面-->
    <div class="inquiry">
        <form id="main_form" action="complete.php" method="post">
            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
            <!--名前-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お名前</strong>
                </div>
                <div class="form_content">
                    <label class="long_text"><?php echo $_SESSION['name'] ?></label>
                </div>
            </div>
            <!--年齢-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">ご年齢</strong>
                </div>
                <div class="form_content">
                    <?php echo $age[$_SESSION['age']] ?>
                </div>
            </div>
            <!--性別-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">性別</strong>
                </div>
                <div class="form_content">
                    <?php echo $gender[$_SESSION['gender']] ?>
                </div>
            </div>
            <!--お問い合わせ-->
            <div class="form_row">
                <div class="form_item">
                    <strong class="form_item_text">お問い合わせ内容</strong>
                </div>
                <div class="form_content">
                    <label class="long_text"><?php echo nl2br($_SESSION['content']) ?></label>
                </div>
            </div>
            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" name="send" value="送信">
                <input class="form_button" type="button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
</body>

</html>