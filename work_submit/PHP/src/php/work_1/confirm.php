<?php
session_start();
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: work.php");
    exit;
}
   
if(empty($_POST["name"])){
    $_SESSION['error_name'] = "この項目は必須です。";
    $error_name = $_SESSION['error_name'];
    header("Location: work.php");
}
if(empty($_POST["age"])){
    $_SESSION['error_age'] = "この項目は必須です。";
    $error_age = $_SESSION['error_age'];
    header("Location: work.php");
}
if(empty($_POST["gender"])|| $_POST['gender'] === ''){
    $_SESSION['error_gender'] = "この項目は必須です。";
    $error_gender = $_SESSION['error_gender'];
    header("Location: work.php");
}
if(empty($_POST["content"])){
    $_SESSION['error_content'] = "この項目は必須です。";
    $error_content = $_SESSION['error_content'];
    header("Location: work.php");
}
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
                            <p class="long_text"><?php echo $_POST["name"]?></p>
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
                                if($_POST["age"] === '1'){
                                    echo '20歳未満';
                                }
                                if($_POST["age"] === '2'){
                                    echo '20~29歳';
                                }
                                if($_POST["age"] === '3'){
                                    echo '30~39歳';
                                }
                                if($_POST["age"] === '4'){
                                    echo '40~49歳';
                                }
                                if($_POST["age"] === '5'){
                                    echo '50~59歳';
                                }
                                if($_POST["age"] === '6'){
                                    echo '60~69歳';
                                }
                                if($_POST["age"] === '6'){
                                    echo '70歳以上';
                                }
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
                                if($_POST["gender"] === '1'){
                                    echo '男性';
                                }
                                if($_POST["gender"] === '2'){
                                    echo '女性';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_items">
                            <b>お問い合わせ内容</b>
                        </div>
                        <div class="form_content_">
                            <input type="hidden" name="content" value="aaa">
                            <p class="long_text"><?php echo $_POST["content"]?></p>
                        </div>
                    </div>
                </div>
                <p class="complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" onclick="history.back()" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>