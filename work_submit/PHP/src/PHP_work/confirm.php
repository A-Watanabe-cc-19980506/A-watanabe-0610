<?php
function h($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

if($_SERVER['REQUEST_METHOD'] !=='POST'){
    header('Location: work.html');
    exit();
}

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$content = $_POST['content'] ?? '';

$age_number = [
    "1" => "20歳未満", "2" => "20~29歳", "3" => "30~39歳", "4" => "40~49歳", 
    "5" => "50~59歳", "6" => "60~69歳", "7" => "70歳以上", 
];

$gender_number = [
    "1" => "男性", "2" => "女性"
];

$error = [];
if(trim($name)=== '' || mb_strlen($name)> 30){
    $error[] = '名前は30文字以内で入力してください。';
}
if(!array_key_exists($age, $age_number)){
    $error[] = '年齢の選択が不正です。';
}
if(!array_key_exists($gender, $gender_number)){
    $error[] = '性別の選択が不正です。';
}
if(trim($content)=== '' || mb_strlen($content)> 1000){
    $error[] = 'お問い合わせ内容は1000文字以内で入力してください。';
}
if(count($error)>0){
    echo implode('<br>', $error);
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>確認画面</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div class="inquiry">
            <h2 class="lwf_link_h2">入力内容をご確認ください</h2>
            <form action="complete.php" method="post">
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content_right"><?= h($name) ?></div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content_right">
                        <?= h($age_number[$age] ?? '') ?>
                    </div>
                </div>
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content_right"><?= h($gender_number[$gender] ?? '') ?></div>
                </div>
                <div class="form_row form_bottom">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ</strong>
                    </div><div class="form_content_right"><?= h($content) ?></div>
                </div>
                
                <input type="hidden" name="name" value="<?php echo h($name); ?>">
                <input type="hidden" name="age" value="<?php echo h($age); ?>">
                <input type="hidden" name="gender" value="<?php echo h($gender); ?>">
                <input type="hidden" name="content" value="<?php echo h($content); ?>">
                
                <p class="confirm_text">上記の内容でよろしければ送信してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                </div>
            </form>

            <div class="button_div">
                <a class="form_button" href="work.html">戻る</a>
            </div>
        </div>
    </body>
</html>