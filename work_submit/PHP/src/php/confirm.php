<?php
session_start();

$_SESSION['name'] = isset($_POST['name'])    ? $_POST['name']    : '';
$_SESSION['age'] = isset($_POST['age'])   ? $_POST['age']     : '';
$_SESSION['gender'] = isset($_POST['gender'])  ? $_POST['gender']  : '';
$_SESSION['content'] = isset($_POST['content']) ? $_POST['content'] : '';

$name    = $_SESSION['name'];
$age     = $_SESSION['age'];
$gender  = $_SESSION['gender'];
$content = $_SESSION['content'];

if($_SERVER["REQUEST_METHOD"]!=="POST"){
    header("Location:work.php#main_form");
    exit;
}

$errors=[]; 

if (empty($_SESSION['name'])) {
    $errors['name'] = 'この項目は必須です'; 
}elseif (mb_strlen($_POST["name"]) > 30) {
    $errors['name'] = 'お名前は30文字以内で入力してください';
}

if (empty($_SESSION['age'])) {
    $errors['age'] = 'この項目は必須です'; 
}

if (empty($_SESSION['gender'])) {
    $errors['gender'] = 'この項目は必須です'; 
}

if (empty($_SESSION['content'])) {
    $errors['content'] = 'この項目は必須です'; 
} elseif (mb_strlen($_POST["content"]) > 1000) {
    $errors['content'] = '内容は1000文字以内で入力してください';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: work.php#main_form"); 
    exit;
}

if (empty($errors)) {

    if (isset($_POST['submit'])) {
        header("Location: complete.php");
        exit;
    }
} else {
    $_SESSION['errors'] = $errors;
    header("Location: work.php#main_form");
    exit;
}


$age_list=[
    "1"=>"20歳未満",
    "2"=>"20~29歳",
    "3"=>"30~39歳",
    "4"=>"40~49歳",
    "5"=>"50~59歳",
    "6"=>"60~69歳",
    "7"=>"70歳以上"
];
$age_text = isset($age_list[$age]) ? $age_list[$age] : '';
?>


<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <title>お問い合わせ -確認</title>
        <link rel="stylesheet" href="confirm.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="inquiry">
            <form id="main_form" method="post" action="complete.php">
                <input type="hidden" name="_token" value="">
                <div class="form_contents">
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="from_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <p class="long_text">
                                <?php echo htmlspecialchars($name, ENT_QUOTES,'UTF-8');?>
                            </p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご年齢</strong>
                        </div>
                        <div class="form_content">
                            <p class>
                                <?php echo htmlspecialchars($age_text,ENT_QUOTES,'UTF-8');?>
                            </p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class ="form_content">
                            <p class>
                                <?php echo htmlspecialchars($gender,ENT_QUOTES,'utf-8');?>
                            </p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class ="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <p class="long_text">
                                <?php echo htmlspecialchars($content,ENT_QUOTES,'utf-8');?>
                            </p>
                        </div>
                    </div>
                </div>
                <p class ="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" id="button" value="戻る">
                </div>
            </form>
            <form id="work_back" action="work.php#main_form" method="get"></form>
        </div>
        <script src="confirm.js"></script>
    </body>
</html>