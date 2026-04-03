<!-- 確認画面 -->
<?php
    session_start();
    $_SESSION = [];
    // postが空なら、リダイレクト
    if(empty($_POST)){
        // header("Location:work.php#ask_link");
        // exit();
    }else{
        $_SESSION = $_POST;
    }

    $errors = [];
    validation_name($_SESSION['name']);
    // この関数で、格納はできています。
    function validation_name($name){
        // 30文字を超えているなら、エラー
        if(strlen($name)>30){
            $errors['name_error']= '30文字以内で入力してください';
        }
        // nameが空なら、エラー
        if(empty($name)){
            $errors['name_error'] = 'この項目は必須です。';
        }
        // エラーが存在するなら、リダイレクト
        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header("Location:work.php#ask_link");
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>php課題</title>
        <!-- 株式会社LWF -->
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
                        <!-- post内のnameを参照 -->
                        <p><?php echo $_SESSION['name'] ; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        ご年齢
                        </div>
                    </div>
                    <div class="form_content">
                        <!-- post内のageを参照 -->
                        <p><?php echo $_SESSION['age'] ; ?></p>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        性別
                        </div>
                    </div>
                    <div class="form_content">
                        <!-- post内のgenderの値によって変更 -->
                        <?php 
                            if($_SESSION['gender'] == 0){
                                echo "<p>男性</p>";
                            }elseif($_SESSION['gender'] == 1){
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
                        <!-- postのquestion内容を参照 -->
                        <p><?php echo $_SESSION['question'] ; ?></p>    
                    </div>
                </div>
            </div>
            <p class="verification_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="verification_button">
                <form class="verification_button_form" method="post" action="completed.php"> 
                    <input type="hidden" name="button" value="">
                    <button class="submit_button" type="submit">送信</button>
                </form>
                <form class="verification_button_form" method="post" action="work.php#ask_link"> 
                    <input type="hidden" name="name" value="<?php echo $_SESSION['name'] ;?>">
                    <input type="hidden" name="age" value="<?php echo $_SESSION['age'] ;?>">
                    <input type="hidden" name="gender" value="<?php echo $_SESSION['gender'] ;?>">
                    <input type="hidden" name="question" value="<?php echo $_SESSION['question'] ;?>">
                    <button class="submit_button" type="submit">戻る</button>
                </form>
            </div>
        </div>
    </body>
</html>

