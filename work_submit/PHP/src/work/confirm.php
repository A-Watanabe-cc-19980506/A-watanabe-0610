<?php
    session_start();
    if($_SERVER['REQUEST_METHOD']!='POST'){
        header("location:http://localhost:8080/work/input.php#contact");
        exit;
    }
    if(empty($_POST['name']) )  {
        $_SESSION['flash']['name'] = 'この項目は必須です。';
    }
    if(mb_strlen($_POST['name']) > 30){
        $_SESSION['flash']['name'] = '30文字以内で入力してください。';
        header('Location:http://localhost:8080/work/input.php#contact');
    } 
    if(empty($_POST['age'])) {
        $_SESSION['flash']['age'] = 'この項目は必須です。';
    }
    $age_list = array(
        "20歳未満",
        "20～29歳",
        "30～39歳",
        "40～49歳",
        "50～59歳",
        "60～69歳",
        "70歳以上"
    );
    if(!in_array($_POST['age'], $age_list , true)) {
        $_SESSION['flash']['age'] = '値が不正です。';
        header('Location:http://localhost:8080/work/input.php#contact');
    }
    if(empty($_POST['gender'])) {
        $_SESSION['flash']['gender'] = 'この項目は必須です。';
      }
    if(empty($_POST['message'])) {
        $_SESSION['flash']['message'] = 'この項目は必須です。';
    }
    if(mb_strlen($_POST["message"]) > 1000) {
        $_SESSION['flash']['message'] = '1000文字以内で入力してください。';
        header('Location:http://localhost:8080/work/input.php#contact');
    }
    if(empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['message'])){
        header('Location:http://localhost:8080/work/input.php#contact');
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
                            <div class="confirm"><?php echo $_POST['gender']; ?></div> 
                        </div>
                    </div>
                    <div class="table-rows">
                        <div class="form-text"><label for="message">お問い合わせ内容</label></div>
                        <div class="form-content">
                            <div class="confirm"><?php echo $_POST['message']; ?></div> 
                        </div>
                    </div>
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