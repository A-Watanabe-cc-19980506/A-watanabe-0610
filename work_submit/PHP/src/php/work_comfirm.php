<?php
    session_start();
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $name = $_POST["name"];
        $age = $_POST["age"];
        $gender = $_POST["gender"];
        $content = $_POST["content"];

        $errors = [];
        if(empty($_POST['name'])){
            $errors['name_error'] = 'この項目は必須です';
        }elseif(mb_strlen($_POST['name']) > 30){
            $errors['name_error'] = '30文字以内で入力してください。';
        }
        if($_POST['age'] === ''){
            $errors['age_error'] = 'この項目は必須です。';
        }
        if(empty($_POST['gender'])){
            $errors['gender_error'] = 'この項目は必須です。';
        }
        if(empty($_POST['content'])){
            $errors['content_error'] = 'この項目は必須です。';
        }elseif(mb_strlen($_POST['content']) > 1000){
            $errors['content_error'] = '1000文字以内で入力してください。';
        }
        if(count($errors) > 0){
            $_SESSION['errors'] = $errors;
            header('Location: work_index.php#inquiry_link');
            exit();
        }
    }else{
        header('Location: work_index.php');
        exit();
    }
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
                    <!--名前-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">お名前</strong>
                        </div>
                        <div class="form-content">
                            <p class="sentences">
                                <input type="hidden" name="name" value="<?php echo $name; ?>">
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
                            <p class>
                                <input type="hidden" name="age" value="<?php echo $age; ?>">
                                <?php echo $age; ?>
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
                            <div>
                                <p class>
                                    <input type="hidden" name="gender" value="<?php echo $gender; ?>">
                                    <?php echo $gender; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!--お問合せ内容-->
                    <div class="form-line">
                        <div class="form-item">
                            <strong class="inqury">お問い合わせ内容</strong>
                        </div>
                        <div class="form-content">
                            <input type="hidden" name="content" value="<?php echo $content; ?>">
                            <p class="break">
                                <?php echo $content; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <p class="complete_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="submit_button">
                    <input class="submit" type="submit" value="送信">
                    <input class="submit" type="button" onclick="history.back(-1)" value="戻る">
                </div>
            </form>
        </div>
    </body>
</html>