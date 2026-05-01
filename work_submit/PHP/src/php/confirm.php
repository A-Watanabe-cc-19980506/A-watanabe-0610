<?php
session_start();
$error = [];
if(empty($_POST['name'])){
    $error['name'] = 'この項目は必須です。';
}elseif(mb_strlen($_POST['name']) > 30){
    $error['name'] = '30文字以内で入力してください。';
}
if(empty($_POST['age'])){
    $error['age'] = 'この項目は必須です。';
}
if(empty($_POST['gender'])){
    $error['gender'] = 'この項目は必須です。';
}
if(empty($_POST['content'])){
    $error['content'] = 'この項目は必須です。';
}elseif(mb_strlen($_POST['content'] > 1000)){
    $error['content'] = '1000文字以内で入力してください。';
}
$_SESSION['data'] = $_POST;
if(count($error) > 0){
    $_SESSION['error'] = $error;
    header('Location: work.php#inquiry_link');
    exit;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div class="inquiry">
            <form id="main_form" action="complete.php" method="post">
                <div class="form_contents">
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="font_set">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="name" value="<?php echo $_POST['name']; ?>">
                            <p class="long_text"><?php echo $_POST['name']; ?></p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="font_set">ご年齢</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>">
                            <?php
                            $AgeArray = [
                                '1' => '20歳未満',
                                '2' => '20~29歳',
                                '3' => '30~39歳',
                                '4' => '40~49歳',
                                '5' => '50~59歳',
                                '6' => '60~69歳',
                                '7' => '70歳以上',
                            ];
                            ?>
                            <p><?php echo $AgeArray[$_POST['age']]; ?></p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="font_set">性別</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="gender" value="<?php echo $_POST['gender']; ?>">
                            <?php
                            $GenderArray = [
                                '1' => '男性',
                                '2' => '女性',
                            ];
                            ?>
                            <p><?php echo $GenderArray[$_POST['gender']]; ?></p>
                        </div>
                    </div>
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="font_set text_center">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="content" value="<?php echo $_POST['content']; ?>">
                            <p class="long_text"><?php echo $_POST['content']; ?></p>
                        </div>
                    </div>
                </div>
                <p class="to_complete font_set">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="submit" formaction="work.php#inquiry_link" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>