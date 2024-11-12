<?php
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $errors = [];
    if(empty($_POST['name'])){
        $errors['name_err'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['name']) > 30){
        $errors['name_err'] = '30文字以内で入力してください。';
    }
    if($_POST['age'] === ''){
        $errors['age_err'] = 'この項目は必須です。';
    }
    if(empty($_POST['gender'])){
        $errors['gender_err'] = 'この項目は必須です。';
    }
    if(empty($_POST['inquery'])){
        $errors['inquery_err'] = 'この項目は必須です。';
    }elseif(mb_strlen($_POST['inquery']) > 1000){
        $errors['inquery_err'] = '1000文字以内で入力してください。';
    }
    // 一つでもルール違反したら入力画面に戻る
    if(count($errors) > 0){
        $_SESSION['errors'] = $errors;
        header('Location: work.php#form_link');
        exit();
    }
}else{
    header('Location: work.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ-確認</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="php_work.css">
    </head>
    <body>
        <div class="inquiry_answer">
            <form id="form_all" action="thanks.php" method="post">
                <div class="form_c">
                        <!-- 名前 -->
                        <div class="form_row">
                            <div class="form_frame">
                                <strong class="contact_item">お名前</strong>
                            </div>
                            <div class="contact_body">
                            <input type="hidden" >
                            <p class=answer> <?php echo $_POST["name"];?></p>
                            </div>
                        </div>
                        <!-- ご年齢 -->
                        <div class="form_row">
                            <div class="form_frame">
                                <strong class="contact_item">ご年齢</strong>
                            </div>
                            <div class="contact_body">
                                <p class=answer>
                                <!-- <?php var_dump($_POST["age"])?> -->
                                <?php
                                //配列番号にてデータ取得。
                                $age = $_POST['age'];
                                $agelist = [
                                    0 => '20歳未満',
                                    1 => '20~29歳',
                                    2 => '30~39歳',
                                    3 => '40~49歳',
                                    4 => '50~59歳',
                                    5 => '60~69歳',
                                    6 => '70歳以上'
                                ];
                                echo $agelist[$age];
                                ?>
                            </div>
                        </div>
                        <!-- 性別 -->
                        <div class="form_row">
                            <div class="form_frame">
                                <strong class="contact_item">性別</strong>
                            </div>
                            <div class="contact_body">
                                <label class="contact_sex"><input type="hidden"></label>
                                <p class=answer><?php echo $_POST["gender"];?></p>
                            </div>
                        </div>
                        <!-- 問い合わせ内容 -->
                        <div class="form_row">
                            <div class="form_frame">
                                <strong class="contact_item">お問い合わせ内容</strong>
                            </div>
                            <div class="contact_body">
                                <input type="hidden">
                                <p class=answer><?php echo $_POST["inquery"];?></p>
                            </div>
                        </div>
                </div>
                    <p class="confirm">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="button_div">
                        <input class="form_button" type="submit" value="送信">
                        <input class="form_button" type="button" onclick="history.back(-1)" value="戻る">
                    </div>    
            </from>
        </div>
    </body>
</html>
