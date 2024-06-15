<?php
    session_start();
    if (count($_POST) === 0) {
        header('Location:/mysql/index.php');
        exit();
    }

    $age = [
        1 => '20歳未満',
        2 => '20～29歳',
        3 => '30～39歳',
        4 => '40～49歳',
        5 => '50～59歳',
        6 => '60～69歳',
        7 => '70歳以上'
    ];
    $age_sent = $age[$_POST['age']];

    $gender = [
        0 => '男性',
        1 => '女性'
    ];
    $gender_sent = $gender[$_POST['gender']];

    if (empty($_POST['name'])) {
        $_SESSION['flash']['name'] = 'お名前は必ず入力してください。';
    } else if (mb_strlen($_POST['name']) > 30) {
        $_SESSION['flash']['name'] = 'お名前は30文字以内で入力してください。';
    }
        
    if (is_null($_POST['age'])) {
        $_SESSION['flash']['age'] = 'ご年齢は必ず入力してください。';
    } else if (!in_array($age_sent,$age)) {
        $_SESSION['flash']['age'] = '正しいご年齢を選択してください。';
    }
    
    if (is_null($_POST['gender'])) {
        $_SESSION['flash']['gender'] = '性別は必ず入力してください。';
    }
    
    if (empty($_POST['question'])) {
        $_SESSION['flash']['question'] = 'お問い合わせ内容は必ず入力してください。';
    } else if (mb_strlen($_POST['question']) > 1000) {
        $_SESSION['flash']['question'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }

    if (mb_strlen($_POST['request']) > 1000) {
        $_SESSION['flash']['request'] = 'ご要望は1000文字以内で入力してください。';
    }

    if (isset($_SESSION['flash'])){
        header('Location:/mysql/index.php#contacts');
        exit();
    }

?>

<html>
    <head>
        <title>お問い合わせ-確認</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0" >
        <link rel="stylesheet" href="comfirm.css">
    </head>
    <body>
    <form action="complete.php" method="post" id="contacts_form">
                <table>
                    <tr>
                        <th id="name">お名前</th>
                        <td id="name_after">
                            <input type="hidden" name="name" value="<?php echo $_POST['name'] ?>">
                            <?php 
                                echo $_POST['name']; 
                            ?>    
                        </td>
                    </tr>
                    <tr>
                        <th id="age">ご年齢</th>
                        <td id="age_after">
                            <input type="hidden" name="age" value="<?php echo $_POST['age'] ?>">
                            <?php
                                echo $age_sent;
                            ?>
                            
                        </td>
                    </tr>
                    <tr>
                        <th id="sex">性別</th>
                        <td id="sex_after">
                            <input type="hidden" name="gender" value="<?php echo $_POST['gender'] ?>">
                            <?php
                                echo $gender_sent;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th id="contents_of_inquiry">お問い合わせ内容</th>
                        <td id="cof_after">
                            <input type="hidden" name="question" value="<?php echo $_POST['question'] ?>">
                            <?php
                                echo $_POST['question'];
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th id="reqest">ご要望</th>
                        <td id="req_after">
                            <input type="hidden" name="request" value="<?php echo $_POST['request'] ?>">
                            <?php
                                echo $_POST['request'];
                            ?>
                        </td>
                    </tr>
                </table>
                <div class="public_div">
                <input type="hidden" name="display_fig" value=<?php echo $_POST['display_fig'] ?>>
                    <?php if ($_POST['display_fig'] == '1') : ?>
                        <p class="text_red public_text">問い合わせを公開する</p>
                        <?php else: ?>
                        <p class="public_text">問い合わせを公開しない</p>    
                    <?php endif ?>
                </div>
                <p id="contacts_content_after">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <input type="hidden" name="token" value=<?php echo $_POST['token'] ?>>
                <div id="submit_div">
                    <input id="contacts_submit" name="submitBtn" type="submit" value="送信">
                    <button id="back" name="backBtn" type="button" onclick="history.back()">戻る</button>   
                </div>
            </form>
    </body>
</html>