<?php
session_start();
//取得されたか確認
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    //keyの中身に入っていない場合、$errorsに格納。
    $errors = [];
    $empty = 'この項目は必須です。';
    $mb = '文字以内で入力してください。';
    $incorrect = '不正な値です。';
    $request = $_POST["request"];
    //emptyで$POST[key]の中身が無ければ$errorsに格納する。
    if (empty($_POST['name'])){
        $errors['name_err'] = $empty;
    }elseif (mb_strlen($_POST['name']) > 30){
        $errors['name_err'] = "30{$mb}";
    }else {
        $name = $_POST['name'];
    }
    //この方法でも同じ。
    
    if ($_POST['age'] === ''){
        $errors['age_err'] = $empty;
    }
    $kazu = [1,2,3,4,5,6,7];
    if(!empty($_POST["age"]) && !array_key_exists($_POST["age"], $kazu)){
        $errors['age_err'] = $incorrect;
    }
    if (empty($_POST['gender'])){
        $errors['gender_err'] = $empty;
    }
    $sex = [1,2];
    if(!empty($_POST["gender"]) && !array_key_exists($_POST["gender"], $sex)){
        $errors['gender_err'] = $incorrect;
    }
    if (empty($_POST['inquery'])){
        $errors['inquery_err'] = $empty;
    }elseif (mb_strlen($_POST['inquery']) > 1000){
        $errors['inquery_err'] = "1000{$mb}";
    }
    if (mb_strlen($_POST['request']) > 1000){
        $errors['request_err'] = "1000{$mb}";
    }
    if ($_POST['display_flg'] == 1) {
        $displqy_flg= "<span style='color:red;'>問い合わせを公開する</span>";
    }else {
        $displqy_flg= "問い合わせを公開しない";
    }
    // 一つでもルール違反したら入力画面に戻る
    if (count($errors) > 0){
        $_SESSION['errors'] = $errors; //エラーバリデーションコメントを保持。１セッション
        header('Location: work.php#form_link');
        exit();
    }
}else {
    header('Location: work.php');
    exit();
}
$_SESSION = $_POST //SESSIONに$POSTデータを保持。１セッション
?>
<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ-確認</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../css/php_work.css">
    </head>
    <body>
        <!--<?php var_dump($_POST['age'])?>-->
        <div class="inquiry_answer">
            <form id="form_all" action="thanks.php" method="POST">
                <div class="form_c">
                    <!-- 名前 -->
                    <div class="form_row">
                        <div class="form_frame">
                            <strong class="contact_item">お名前</strong>
                        </div>
                        <div class="contact_body">
                            <p class=answer name="name"> <?php echo $name;?></p>
                        </div>
                    </div>
                    <!-- ご年齢 -->
                    <div class="form_row">
                        <div class="form_frame">
                            <strong class="contact_item">ご年齢</strong>
                        </div>
                        <div class="contact_body">
                            <p class="answer" name="age">
                            <?php
                                $age_list = [
                                    1 => '20歳未満',
                                    2 => '20~29歳',
                                    3 => '30~39歳',
                                    4 => '40~49歳',
                                    5 => '50~59歳',
                                    6 => '60~69歳',
                                    7 => '70歳以上'
                                ];
                                echo $age_list[$_POST["age"]];
                            ?>
                            </p>
                        </div>
                    </div>
                    <!-- 性別 -->
                    <div class="form_row">
                        <div class="form_frame">
                            <strong class="contact_item">性別</strong>
                        </div>
                        <div class="contact_body">
                            <label class="contact_sex"></label>
                            <p class="answer" name="gender">
                                <?php if ($_POST["gender"] == 1){
                                    echo '男性';
                                }elseif ($_POST["gender"] == 2){
                                    echo '女性';
                                }
                            ?></p>
                        </div>
                    </div>
                    <!-- 問い合わせ内容 -->
                    <div class="form_row">
                        <div class="form_frame">
                            <strong class="contact_item">お問い合わせ内容</strong>
                        </div>
                        <div class="contact_body">
                            <p class="answer" name="inquery"><?php echo $_POST["inquery"];?></p>
                        </div>
                    </div>
                    <!--　ご要望　-->
                    <div class="form_row" style="border-bottom: 1px solid silver;">
                        <div class="form_frame">
                            <strong class="contact_item">ご要望</strong>
                        </div>
                        <div class="contact_body">
                            <p class="answer" name="request"><?php echo $_POST["request"];?></p>
                        </div>
                    </div>
                    <p class="open_inquery" name="display_flg"><?php echo $displqy_flg ?></p>
                </div>
                <p class="confirm">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" onclick="history.back(-1)" value="戻る">
                </div> 
            </form>
        </div>
    </body>
</html>
