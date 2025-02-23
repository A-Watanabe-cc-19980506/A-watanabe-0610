<?php
session_start();
$_SESSION['errors_name'] =  "";
$_SESSION['errors_age'] = "";
$_SESSION['errors_sexiarity'] = "";
$_SESSION['errors_submit_other'] = "";

$name = $_POST['username'];
$age = $_POST['age'];
$sexiarity = $_POST['sexiarity'];
$other = $_POST['submit_other'];
$is_redirect = true;

$ageOption = [
    "20歳未満",
    "20～29歳",
    "30～39歳",
    "40～49歳",
    "50～59歳",
    "60～69歳",
    "70歳以上"
];


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST)){    
        if(empty($name)){
            $_SESSION['errors_name'] =  '<p class="error_msg">この項目は必須です。</p>';
            $is_redirect = false;
        } elseif(mb_strlen($name > 30)){
            $_SESSION['errors_name'] =  '<p class="error_msg">30文字以内で入力してください。</p>';
            $is_redirect = false;
        }
        if(empty($age)){
            $_SESSION['errors_age'] =  '<p class="error_msg">この項目は必須です。</p>';
            $is_redirect = false;
        } else{
            foreach($ageOption as $value){
                if($age == $value){
                    break;
                }else{
                    $_SESSION['errors_age'] =  '<p class="error_msg">この項目は必須です。</p>';
                    $is_redirect = false;
                }
            }
        }
        if(empty($sexiarity)){
            $_SESSION['errors_sexiarity'] =  '<p class="error_msg">この項目は必須です。</p>';
            $is_redirect = false;
        } elseif($sexiarity == "males"){
            $sexiarity = "男性";
        } elseif($sexiarity == "females"){
            $sexiarity = "女性";
        }else{
            $_SESSION['errors_sexiarity'] =  '<p class="error_msg">この項目は必須です。</p>';
            $is_redirect = false;
        }
        if(empty($other)){
            $_SESSION['errors_submit_other'] =  '<p class="error_msg">この項目は必須です。</p>';
            $is_redirect = false;
        } elseif(mb_strlen($other) > 1000){
            $_SESSION['errors_submit_other'] =  '<p class="error_msg">1000文字以内で入力してください。</p>';
            $is_redirect = false;
        }
        if($is_redirect === false){
            header('location:http://localhost:8080/php/work/work.php#jump_3');
            exit();
        }
    }   
}else{
    header('location:http://localhost:8080/php/work/work.php');
    exit();
}


?>
<html>
    <head>
        <title>株式会社LWF</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
    <form method="POST" action="complete.php" class="form_css">
        <div class="form_contents">
            <div class="form_row">
                <div class="form_item">お名前</div>
                    <div class="form_content">
                        <?php echo $name; ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">ご年齢</div>
                        <div class="form_content">
                            <?php echo $age; ?>
                        </div>
                    </div>
                <div class="form_row">
                    <div class="form_item">性別</div>
                        <div class="form_content">
                            <?php echo $sexiarity; ?>
                        </div>
                    </div>
                <div class="form_row">
                    <div class="form_item">お問い合わせ内容</div>
                        <div class="form_content">
                            <?php echo $other; ?>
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