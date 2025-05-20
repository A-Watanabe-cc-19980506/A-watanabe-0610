<?php
session_start();
if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
    die('お問い合わせの送信に失敗しました');
}
if (empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['contact'])) {
    header("Location:http://localhost:8080/work.php?id='section3'");
}
if (empty($_POST['name'])) {
    $_SESSION['flash']['name'] = 'この項目は必須です';
}
if (empty($_POST['age'])) {
    $_SESSION['flash']['age'] = 'この項目は必須です';
}
if (empty($_POST['gender'])) {
    $_SESSION['flash']['gender'] = 'この項目は必須です';
}
if (empty($_POST['contact'])) {
    $_SESSION['flash']['contact'] = 'この項目は必須です';
}
?>
<html>

<head>
    <title>お問い合わせ確認</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <div class="inquiry font-serif">
        <form action="complete.php" method="post"></form>
        <div>
            <form class="width-90">
                <div class="form-display">
                    <div class="width-30 color-green">
                        <div>
                            <p class="text-bold">お名前</p>
                        </div>
                    </div>
                    <div class="width-70">
                        <input type="hidden" name="name" value="<?php $_POST["name"] ?>">
                        <p class="font-none long-text"><?php echo $_POST["name"] ?></p>
                    </div>
                </div>
                <div class="form-display">
                    <div class="width-30 color-green">
                        <p class="text-bold">ご年齢</p>
                    </div>
                    <div class="width-70">
                        <input type="hidden" name="age" value="<?php $_POST["age"] ?>">
                        <p class="font-none"><?php echo $_POST["age"] ?></p>
                    </div>
                </div>
                <div class="form-display">
                    <div class="width-30 color-green">
                        <p class="text-bold">性別</p>
                    </div>
                    <div class="width-70 gender font-none">
                        <input type="hidden" name="gender" value="<?php $_POST["gender"] ?>">
                        <p class="font-none">
                            <?php
                            $_POST["gender"];
                            if ($_POST["gender"] == 'male') {
                                echo '男性';
                            } else {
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
                        <input type="hidden" name="age" value="<?php $_POST["contact"] ?>">
                        <p class="font-none long-text"><?php echo $_POST["contact"] ?></p>
                    </div>
                </div>

                <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="form-btn">
                    <input type="submit" value="送信">
                    <input type="button" onclick="history.back()" value="戻る">
                </div>
            </form>
        </div>
</body>

</html>