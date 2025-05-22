<?php
session_start();
if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
    die('お問い合わせの送信に失敗しました');
}

if (empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['contact']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location:http://localhost:8080/work.php?id=#section3");
}

if (empty($_POST['name'])) {
    $_SESSION['name_error'] = 'この項目は必須です。';
}
if (empty($_POST['age'])) {
    $_SESSION['age_error'] = 'この項目は必須です。';
}
if (empty($_POST['gender'])) {
    $_SESSION['gender_error'] = 'この項目は必須です。';
}
if (empty($_POST['contact'])) {
    $_SESSION['contact_error'] = 'この項目は必須です。';
}


$_SESSION['name'] = $_POST['name'];
$_SESSION['age'] = $_POST['age'];
$_SESSION['gender'] = $_POST['gender'];
$_SESSION['contact'] = $_POST['contact'];
?>


<html>

<head>
    <title>お問い合わせ確認</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <div class="inquiry font-serif">
        <form action="complete.php" method="post" class="width-90">
            <div class="form-display">
                <div class="width-30 color-green">
                    <div>
                        <p class="text-bold">お名前</p>
                    </div>
                </div>
                <div class="width-70">
                    <input type="hidden" name="name" value="<?php $name; ?>">
                    <p class="font-none long-text"><?php echo $_POST['name']; ?></p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green">
                    <p class="text-bold">ご年齢</p>
                </div>
                <div class="width-70">
                    <input type="hidden" name="age" value="<?php $age ?>">
                    <p class="font-none"><?php echo $_POST['age']; ?></p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green">
                    <p class="text-bold">性別</p>
                </div>
                <div class="width-70 gender font-none">
                    <input type="hidden" name="gender" value="<?php $_POST['gender']; ?>">
                    <p class="font-none">
                        <?php
                        if ($_POST['gender'] == '1') {
                            echo '男性';
                        } elseif ($_POST['gender'] == '2') {
                            echo '女性';
                        }
                        ?>
                    </p>
                </div>
            </div>
            <div class="form-display">
                <div class="width-30 color-green border-bottom">
                    <p class="text-bold">お問い合わせ内容</p>
                </div>
                <div class="width-70 border-bottom">
                    <input type="hidden" name="age" value="<?php $contact; ?>">
                    <p class="font-none long-text"><?php echo $_POST['contact']; ?></p>
                </div>
            </div>

            <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="form-btn">
                <input type="submit" value="送信">
                <input type="button" onclick="location.href='work.php?id=#section3'" value="戻る">
            </div>
        </form>
    </div>
</body>
<?php
?>

</html>
<?php
?>