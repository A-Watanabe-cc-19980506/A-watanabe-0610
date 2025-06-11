<?php
    session_start();
    
    $name = trim($_POST['name'] ?? '');
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $content= trim($_POST['content'] ?? '');

    $_SESSION['form'] = compact('name', 'age', 'gender', 'content');

    $errors = [];
    
    if ($name === '' || mb_strlen($name) > 30) {
    $errors['name'] = '名前を正しく入力してください（30文字以内）';
    }

    $valid_ages = ['20歳未満', '20歳~29歳', '30歳~39歳', '40歳~49歳', '50歳~59歳', '60歳~69歳', '70歳以上'];
    if (!in_array($age, $valid_ages, true )) {
      $errors['age'] = "年齢を選択してください";  
    } 
    

    if (!in_array($gender,['男性','女性'], true)) {
        $errors['gender'] = "性別を選択してください";
    }

    if ($content === '' || mb_strlen($content) > 1000) {
    $errors['content'] = 'お問い合わせ内容を正しく入力してください（1000文字以内）';
    }

    if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: work.php#inquiry_section');
    exit;
    }
?>

<html>
    <head>
         <meta charset="utf-8">
         <link rel="stylesheet" href="work.css">
    </head>

    <body>
        <!--確認画面-->
        <!--入力画面-->
        <form id="main_form" method="post" action="work_complete.php">
             <input type="hidden" name="back" value="1">
             <input class="form_button" type="submit" value="戻る">
            <div class="form_contents">
                <!--名前-->
                <div class="form_row">
                     <div class="form_item">
                         <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <input type ="hidden" name="name" value="<?= htmlspecialchars($_POST['name'], ENT_QUOTES) ?>">
                        <p class="long_text"><?php echo $_POST["name"]; ?></p>
                    </div>
                </div>
                <!--年齢-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">年齢</strong>
                    </div>
                    <div class="form_content">
                        <input type ="hidden" name="age" value="<?= htmlspecialchars($_POST['age'], ENT_QUOTES) ?>">
                        <p><?php echo $_POST["age"]; ?></p>
                    </div>
                </div>
                <!--性別-->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <input type ="hidden" name="gender" value="<?= htmlspecialchars($_POST['gender'], ENT_QUOTES) ?>">
                        <p><?php echo $_POST["gender"]; ?></p>
                    </div>
                </div>
                 <!--問い合わせ-->
                <div class="form_row">
                     <div class="form_item">
                         <strong class="form_item_text">お問い合わせ内容</strong>
                     </div>
                    <div class="form_content">
                        <input type ="hidden" name="content" value="<?= htmlspecialchars($_POST['content'], ENT_QUOTES) ?>">
                        <p class="long_text"><?= nl2br(htmlspecialchars($_POST['content'], ENT_QUOTES)) ?></p>
                    </div>
                </div>
            </div>
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" value="送信">
                <input class="form_button" type="button" onclick= "history.back()" value="戻る">
            </div>
        </form>
    </body>    
</html>