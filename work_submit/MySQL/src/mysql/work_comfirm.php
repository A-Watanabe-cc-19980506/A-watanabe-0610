<?php
    session_start();
    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        header('Location: work_index.php'); 
        exit();
    }

    // それぞれを＄_POSTで取得・格納
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $question = $_POST["question"];
    $request = $_POST["request"];
    $display_flg = $_POST["display_flg"];
    
    // お問い合わせ公開/非公開　表示処理
    if($_POST['display_flg'] == 1){
        $display_flg_message = "<span style='color: red;'>問い合わせを公開する </span>";
    }else{
        $display_flg_message = '問い合わせを公開しない';
    }

    // エラー文
    $errors = [];
    $empty = 'この項目は必須です。';
    $wrong = '不正な値です。';
    $count = '文字以内で入力してください。';
    if(empty($_POST['name'])){
        $errors['name_error'] = $empty;
    }elseif(mb_strlen($_POST['name']) > 30){
        $errors['name_error'] = "30{$count}";
    }
    if($_POST['age'] === ''){
        $errors['age_error'] = $empty;
    }
    // 年齢リスト
    $age_list = [
        1 => '20歳未満',
        2 => '20~29歳',
        3 => '30~39歳',
        4 => '40~49歳',
        5 => '50~59歳',
        6 => '60~69歳',
        7 => '70歳以上'
    ];
    if(!empty($_POST['age']) && !array_key_exists($_POST['age'], $age_list)){
        $errors['age_error'] = $wrong;
    }
    if(empty($_POST['gender'])){
        $errors['gender_error'] = $empty;
    }
    // 性別タイプ
    $gender_type = [
        1 => "男性",
        2 => "女性"
    ];
    if(!empty($_POST['gender']) && !array_key_exists($_POST['gender'], $gender_type)){
        $errors['gender_error'] = $wrong;
    }
    if(empty($_POST['question'])){
        $errors['question_error'] = $empty;
    }if(mb_strlen($_POST['question']) > 1000){
        $errors['question_error'] = "1000{$count}";
    }if(mb_strlen($_POST['request']) > 1000){
        $errors['request_error'] = "1000{$count}";
    }
    if(count($errors) > 0){
        $_SESSION['errors'] = $errors;
        header('Location: work_index.php#inquiry_link');
        exit();
    }
    
    //二重送信防止用トークンの発行
    $token = uniqid('',true);;
    //トークンをセッション変数にセット
    $_SESSION['token'] = $token;
    $_SESSION['name'] = $name;
    $_SESSION['age'] = $age;
    $_SESSION['gender'] = $gender;
    $_SESSION['question'] = $question;
    $_SESSION['request'] = $request;
    $_SESSION['display_flg'] = $display_flg;
?>

<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="work_php.css">
    </head>
    <body>
        <div class="form-link">
            <form action="work_send.php" method="POST" class="form-main">
                <div class="form">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">
                    <!--名前-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">お名前</strong>
                        </div>
                        <div class="form-content">
                            <p class="sentences" name="name">
                                <?php echo $name; ?>
                                <br/>
                            </p>
                        </div>
                    </div>
                    <!--年齢-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">ご年齢</strong>
                        </div>
                        <div class="form-content">
                            <p name="age">
                                <?php echo $age_list[$_POST['age']]; ?>
                                <br/>
                            </p>
                        </div>
                    </div>
                    <!--性別-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">性別</strong>
                        </div>
                        <div class="form-content">
                            <p name="gender">
                                <?php echo $gender_type[$_POST['gender']]; ?>
                                <br/>
                            </p>
                        </div>
                    </div>
                    <!--お問合せ内容-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">お問い合わせ内容</strong>
                        </div>
                        <div class="form-content">
                            <p class="break"  name="questin">
                                <?php echo $question; ?>
                            </p>
                        </div>
                    </div>
                    <!--ご要望-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">ご要望</strong>
                        </div>
                        <div class="form-content">
                            <p class="break" name="request">
                                <?php echo $request; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!--お問合せ公開/非公開-->
                <div style="text-align: center; font-family: serif;">
                   <p name="display_flg">
                        <?php echo $display_flg_message; ?>
                    </p>
                </div>
                <p class="complete_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="submit_button">
                    <input type="hidden" name="token" value="<?php echo $token;?>">
                    <input class="submit" type="submit" value="送信">
                    <input class="submit" type="button" onclick="history.back(-1)" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>