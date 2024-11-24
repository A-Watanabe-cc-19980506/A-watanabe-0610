<?php 
session_start(); 

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: work.php");
    exit;
}

//age,genderの番号を項目内容へ変換する
$ageLabel = array (
    "20歳未満" => 1,
    "20~29歳" => 2,
    "30~39歳" => 3,
    "40~49歳" => 4,
    "50~59歳" => 5,
    "60~69歳" => 6,
    "70歳以上" => 7
);
$selectedLabelAge = array_search($_SESSION['age'], $ageLabel);

$genderLabel = array (
    "男性" => 1,
    "女性" => 2
);
$selectedLabelGender = array_search($_SESSION['gender'], $genderLabel);

//各フォーム入力内容の取得
$name = htmlspecialchars($_SESSION['name'] ?? '');
$age = $selectedLabelAge;
$gender = $selectedLabelGender;
$content = htmlspecialchars($_SESSION['content'] ?? '');
$request = htmlspecialchars($_SESSION['request'] ?? '');
$display_flg = htmlspecialchars($_SESSION['display_flg'] ?? '');
?>

<html>
    <head>
        <meta charset="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="./work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="inquery">
            <form id="main_form" method="POST" action="./db_submission.php"> <!--フォーム確定-->
                <div class="form_contents">
                    <!--お名前-->
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">お名前</strong>
                            </div>
                            <div class="form_content">
                                <input type="hidden" name="name" value="<?php echo $_SESSION['name'];?>">
                                <p>
                                    <?php echo $name;?> <!--お名前の入力内容-->
                                </p>
                            </div>
                        </div>
                    <!--ご年齢-->
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">ご年齢</strong>
                            </div>
                            <div class="form_content">
                                <input type="hidden" name="age" value="<?php echo $_SESSION['age'];?>"> 
                                <p>
                                    <?php echo $age;?><!--年齢の入力内容-->
                                </p>
                            </div>
                        </div>
                    <!--性別-->
                        <div class="form_row">
                            <div class="form_item">
                                <strong class="form_item_text">性別</strong>
                            </div>
                            <div class="form_content">
                                <input type="hidden" name="gender" value="<?php echo $_SESSION['gender'];?>"> 
                                <p>
                                    <?php echo $gender;?><!--性別の入力内容-->
                                </p>
                            </div>
                        </div>
                    <!-- 問い合わせ -->
                            <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">お問い合わせ内容</strong>
                                </div>
                                <div class="form_content">
                                    <input type="hidden" name="content" value="<?php echo $_SESSION['content'];?>"> 
                                    <p>
                                        <?php echo $content;?><!--問い合わせlontext入力内容-->
                                    </p>
                                </div>
                            </div>
                </div>
                    <!-- ご要望 -->
                            <div class="form_row">
                                <div class="form_item">
                                    <strong class="form_item_text">ご要望</strong>
                                </div>
                                <div class="form_content">
                                    <input type="hidden" name="request" value="<?php echo $_SESSION['request'];?>"> 
                                    <p>
                                        <?php echo $request;?><!--要望入力内容-->
                                    </p>
                                </div>
                            </div>
                </div>
            <!--公開非公開-->
                <?php
                    if ($_SESSION['display_flg'] == 1){
                        echo '<p style="color: red; text-align: center;">問い合わせを公開する</p>';
                    } else{
                        echo '<p style="text-align: center;">問い合わせを公開しない</p>';
                    }
                ?>
                <input type="hidden" name="display_flg" value="<?php echo $display_flg; ?>">
            <!--送信ボタン-->
                <p class="confirm_text to_confirm" >上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_form_confirm">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" onclick="history.back()" value="戻る"> 
                </div>
            </form>
        </div>
                    
        </div>
    </body>
</html>
