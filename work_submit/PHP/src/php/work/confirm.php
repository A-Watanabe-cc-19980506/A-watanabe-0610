<?php
session_start();
$_SESSION['username'] =  $_GET['username'];
$_SESSION['age'] = $_GET['age'];
$_SESSION['sexiarity'] = $_GET['sexiarity'];
$_SESSION['submit_other'] = $_GET['submit_other'];


if($_SESSION['redirecter'] < 4){
    header('location:http://localhost:8082/php/work/work.php#jump_3');
    exit();
}
var_dump($_SESSION['redirecter']);
unset($_SESSION['redirecter']);
?>
<html>
    <head>
        <title>株式会社LWF</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
    <form action="complete.php" class="form_css">
        <div class="form_contents">
            <div class="form_row">
                <div class="form_item">お名前</div>
                    <div class="form_content">
                        <?php echo $_SESSION['username']; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">ご年齢</div>
                        <div class="form_content">
                            <?php echo $_SESSION['age']; ?>
                        </div>
                    </div>
                <div class="form_row">
                    <div class="form_item">性別</div>
                        <div class="form_content sexiarity_font">
                            <?php echo $_SESSION['sexiarity']; ?>
                        </div>
                    </div>
                <div class="form_row">
                    <div class="form_item">お問い合わせ内容</div>
                        <div class="form_content">
                            <?php echo $_SESSION['submit_other']; ?>
                        </div>
                    </div>
                </div>
                <div class="submit_other">
                    <p class="confirm_p">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="button_flex">
                        <input type="submit" value="送信" class="submit_button">
                        <input type="button" onclick="history.back()" value="戻る" class="submit_button">
                    </div>
                </div>
    </body>
</html>