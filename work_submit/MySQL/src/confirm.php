<?php
    session_start();
    if($_SERVER['REQUEST_METHOD']!='POST'){
        header("location:http://localhost:8080/input.php#contact");
        exit;
    }
    $_SESSION['name'] = $_POST['name'] ?? '';
    $_SESSION['age'] = intval($_POST['age']) ?? '';
    $_SESSION['gender'] = intval($_POST['gender']) ?? '';
    $_SESSION['question'] = $_POST['question'] ?? '';
    $_SESSION['request'] = $_POST['request'] ?? '';
    if(empty($_POST['name']) )  {
        $_SESSION['flash']['name'] = 'お名前は必ず入力してください。';
    }elseif(mb_strlen($_POST['name']) > 30){
        $_SESSION['flash']['name'] = 'お名前は30文字以内で入力してください。';
        header('Location:http://localhost:8080/input.php#contact');
    } 
    if(empty($_POST['age'])) {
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
    if(!isset($age_list[$_POST['age']])) {
        $_SESSION['flash']['age'] = '不正な値です。';
        header('Location:http://localhost:8080/input.php#contact');
        exit();
    }
    $_SESSION['age']=$age_list[$_POST['age']];
    if(empty($_POST['gender'])) {
        $_SESSION['flash']['gender'] = '性別は必ず入力してください。';
      }
    if(empty($_POST['question'])) {
        $_SESSION['flash']['question'] = 'お問い合わせ内容は必ず入力してください。';
    }elseif(mb_strlen($_POST["question"]) > 1000) {
        $_SESSION['flash']['question'] = 'お問い合わせ内容は1000文字以内で入力してください。';
        header('Location:http://localhost:8080/input.php#contact');
    }
    if(mb_strlen($_POST["request"]) > 1000) {
        $_SESSION['flash']['request'] = 'ご要望は1000文字以内で入力してください。';
        header('Location:http://localhost:8080/input.php#contact');
    }
    $_SESSION['display_flg'] = isset($_POST['display_flg']) ? 1: 0;
    if(empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['question'])){
        header('Location:http://localhost:8080/input.php#contact');
    }
    
?>
<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <section id="contact">
            <form action="completion.php" method="post">
                <div class="contact-form">
                    <div class="table-rows">
                        <div class="form-text"><label for="name">お名前</label></div>
                        <div class="form-content">
                        <div class="confirm"><?php echo $_POST["name"]; ?></div> 
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text"><label for="age">ご年齢</label></div>
                        <div class="form-content">
                            <div class="confirm"><?php echo $_POST['age']; ?></div> 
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
                            <div class="confirm"><?php echo $_POST['question']; ?></div> 
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text"><label for="request">ご要望</label></div>
                        <div class="form-content">
                            <div class="confirm"><?php echo $_POST['request']; ?></div> 
                        </div>
                    </div>
                </div>
                <div class="check-box">
                    <?php if (isset($_POST['display_flg']) && $_POST['display_flg'] === '1'): ?>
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