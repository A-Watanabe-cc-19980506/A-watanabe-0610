<?php
    session_start();
    if ( $_SERVER["REQUEST_METHOD"] != 'POST' ) {
        session_destroy();
        header("Location:work.php#ask_link");
        exit();
    }
    $_POST['name'] = preg_replace('/^[ 　]+/u', '', $_POST['name']);
    $_POST['name'] = preg_replace('/[ 　]+$/u', '', $_POST['name']);
    
    $_POST['question'] = preg_replace('/^[ 　]+/u', '', $_POST['question']);
    $_POST['question'] = preg_replace('/[ 　]+$/u', '', $_POST['question']);

    $_POST['name'] = trim($_POST['name']);
    $_POST['question'] = trim($_POST['question']);
    validation($_POST);

    function validation($check) 
    {
        $errors = [];
        if ( mb_strlen($check['name']) > 30) {
            $errors['name_error']= '30文字以内で入力してください';
        } elseif ( empty($check['name']) ) {
            $errors['name_error']= 'この項目は必須です。';
        }

        if ( empty($check['age']) ) {
            $errors['age_error']= 'この項目は必須です。';
        }

        if ( empty($check['gender']) ) {
            $errors['gender_error']= 'この項目は必須です。';
        }

        if ( mb_strlen($check['question']) > 1000 ) {
            $errors['question_error']= '1000文字以内で入力してください';
        } elseif ( empty($check['question']) ) {
            $errors['question_error']= 'この項目は必須です。';
        }
        
        if ( !empty($errors) ) {
            $_SESSION['errors'] = $errors;
            header("Location:work.php#ask_link");
            exit();
        }else{
            $_SESSION = $_POST;
        }
    }
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>お問い合わせ-確認</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
        <div class="form_all">
            <div class="form_box">
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        お名前
                        </div>
                    </div>
                    <div class="form_content">
                        <p><?php echo htmlspecialchars($_SESSION['name']) ; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        ご年齢
                        </div>
                    </div>
                    <div class="form_content">
                        <p><?php echo htmlspecialchars($_SESSION['age']) ; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        性別
                        </div>
                    </div>
                    <div class="form_content">
                        <?php 
                            if ($_SESSION['gender'] == 1) {
                                echo "<p>男性</p>";
                            } elseif ($_SESSION['gender'] == 2) {
                                echo "<p>女性</p>";            
                            }
                        ?>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        お問い合わせ内容
                        </div>
                    </div>
                    <div class="form_content">
                        <!-- htmlspecialchars nl2br -->
                        <p><?php echo nl2br(htmlspecialchars($_SESSION['question'])) ; ?></p>    
                    </div>
                </div>
            </div>
            <p class="verification_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="verification_button">
                <form class="verification_button_form" method="post" action="completed.php"> 
                    <input type="hidden" name="button" value="">
                    <button class="submit_button" type="submit">送信</button>
                </form>
                <form class="verification_button_form" method="get" action="work.php#ask_link"> 
                    <button class="submit_button" type="submit">戻る</button>
                </form>
            </div>
        </div>
    </body>
</html>

