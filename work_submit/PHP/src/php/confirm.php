<?php
session_start();

$name =isset($_POST['name'])? $_POST['name'] : '';
$age_val=isset($_POST['age'])? $_POST['age'] : '';
$gender=isset($_POST['gender'])? $_POST['gender'] :'';
$content =isset($_POST['content'])? $_POST['content'] :'';


$_SESSION['name'] =$name;
$_SESSION['age'] =$age_val;
$_SESSION['gender'] =$gender;
$_SESSION['content'] =$content;


if(empty($_POST["name"])) {
    $errors['name'] = 'お名前は必須項目です';
}

if (!empty($errors)) {
    $_SESSION['flash'] = $errors;
    session_write_close();
    header('Location: work.php#main_form');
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
$age_text = isset($age_list[$age_val])? $age_list[$age_val] :'';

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
        <div class=inquiry>
            <form id=main_form method=post action=http://localhost:8080/php/complete.php>
                <input type="hidden" name="_token" value="">
                <div class=form_contents>
                    <div class= form_row>
                        <div class= form_item>
                            <strong class= from_item_text>お名前</strong>
                        </div>
                        <div class=form_content>
                            <input type =hidden name =name value ="<?php echo htmlspecialchars($name,ENT_QUOTES,'UTF-8');?>">
                            <p class =long_text><?php echo htmlspecialchars($name, ENT_QUOTES,'UTF-8');?></p>
                        </div>
                    </div>
                    <div class =form_row>
                        <div class =form_item>
                            <strong class =form_item_text>ご年齢</strong>
                        </div>
                        <div class =form_content>
                            <input type="hidden" name=age value ="<?php echo htmlspecialchars($age_text,ENT_QUOTES,'utf-8');?>">
                            <p class><?php echo htmlspecialchars($age_text,ENT_QUOTES,'UTF-8');?></p>
                        </div>
                    </div>
                    <div class =form_row>
                        <div class =form_item>
                            <strong class =form_item_text>性別</strong>
                        </div>
                        <div class =form_content>
                            <input type =hidden name =gender value ="<?php echo htmlspecialchars($gender,ENT_QUOTES,'utf-8');?>">
                            <p class><?php echo htmlspecialchars($gender,ENT_QUOTES,'utf-8');?></p>
                        </div>
                    </div>
                    <div class =form_row>
                        <div class =form_item>
                            <strong class =form_item_text>お問い合わせ内容</strong>
                        </div>
                        <div class =form_content>
                            <input type =hidden name =content value ="<?php echo htmlspecialchars($content,ENT_QUOTES,'utf-8');?>">
                            <p class =long_text><?php echo htmlspecialchars($content,ENT_QUOTES,'utf-8');?></p>
                        </div>
                    </div>
                </div>
                <p class =to_complete>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信"><br>
                    <input class="form_button" type="button" onclick="history.back();" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>