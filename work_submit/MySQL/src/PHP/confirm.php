<?php
    session_start();
    if($_SERVER['REQUEST_METHOD']!='POST'){
        header("location:http://localhost:8080/input.php#contact");
        exit;
    }
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $question = $_POST['question'] ?? '';
    $request = $_POST['request'] ?? '';
    $display_flg = isset($_POST['display_flg']) ? 1 : 0;

    $_SESSION['name'] = $name;
    $_SESSION['age'] = $age;
    $_SESSION['gender'] = $gender;
    $_SESSION['question'] = $question;
    $_SESSION['request'] = $request;
    $_SESSION['display_flg'] = $display_flg;

    $errors = [];
    if(empty($name) )  {
        $_SESSION['flash']['name'] = 'お名前は必ず入力してください。';
    }elseif(mb_strlen($name) > 30){
        $_SESSION['flash']['name'] = 'お名前は30文字以内で入力してください。';
    } 
    if(empty($age)) {
        $_SESSION['flash']['age'] = 'ご年齢は必ず入力してください。';
    }
    $age_list = array(
        "20歳未満"=>1,
        "20～29歳" =>2,
        "30～39歳"=>3, 
        "40～49歳" =>4,
        "50～59歳" =>5,
        "60～69歳" =>6,
        "70歳以上" =>7
    );
    if(!isset($age_list[$age])) {
        $_SESSION['flash']['age'] = '不正な値です。';
    }else{
        $_SESSION['age']=$age_list[$age];
    }
    if(empty($gender)){
        $_SESSION['flash']['gender'] = '性別は必ず入力してください。';
    }
    if(empty($question)) {
        $_SESSION['flash']['question'] = 'お問い合わせ内容は必ず入力してください。';
    }elseif(mb_strlen($question) > 1000) {
        $_SESSION['flash']['question'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }
    if(mb_strlen($request) > 1000) {
        $_SESSION['flash']['request'] = 'ご要望は1000文字以内で入力してください。';
    }
    if (!empty($_SESSION['flash'])) {
        header("Location: http://localhost:8080/php/input.php#contact");
        exit;
    }
    
?>
<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="../CSS/work.css">
    </head>
    <body>
        <section id="contact">
            <form action="completion.php" method="post">
                <div class="contact-form">
                    <div class="table-rows">
                        <div class="form-text"><label for="name">お名前</label></div>
                        <div class="form-content">
                        <div class="confirm"><?php echo $name; ?></div> 
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text"><label for="age">ご年齢</label></div>
                        <div class="form-content">
                            <div class="confirm"><?php echo $age; ?></div> 
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text">性別</div>
                        <div class="form-content">
                            <div class="confirm">
                                <?php 
                                    if($_SESSION['age'] === 1){
                                        echo"男性";
                                    }else{
                                        echo"女性";
                                    } 
                                ?> 
                            </div>    
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text"><label for="question">お問い合わせ内容</label></div>
                        <div class="form-content">
                            <div class="confirm-area"><?php echo nl2br(htmlspecialchars($question, ENT_QUOTES, 'UTF-8')); ?></div> 
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text"><label for="request">ご要望</label></div>
                        <div class="form-content">
                            <div class="confirm-area"><?php echo nl2br(htmlspecialchars($request, ENT_QUOTES, 'UTF-8')); ?></div> 
                        </div>
                    </div>
                </div>
                <div class="check-box">
                    <?php if  ($display_flg == '1'): ?>
                        <p class="open">問い合わせを公開する</p>
                        <?php else: ?>
                        <p>問い合わせを公開しない</p>
                        <?php endif;?>
                </div>
                <p class="confirm-txt">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="input-btn">
                    <input class="submit-btn" type="submit" name="completion" value="送信">
                    <button class="submit-btn" type="button" onclick=history.back()>戻る</button>
                </div>
            </form>
        </section> 
    </body>

</html>