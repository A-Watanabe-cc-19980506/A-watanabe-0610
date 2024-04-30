<?php
    session_start();
    if (count($_POST) === 0) {
        header('Location:/php/index.php#contacts');
    }

    $age = array();
    $age[0] = '20歳未満';
    $age[1] = '20～29歳';
    $age[2] = '30～39歳';
    $age[3] = '40～49歳';
    $age[4] = '50～59歳';
    $age[5] = '60～69歳';
    $age[6] = '70歳以上';

    if (empty($_POST['name']) || !empty($_POST['name']) || empty($_POST['age']) || !empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['contents_of_inquiry'])) {
        if (empty($_POST['name'])) {
            $_SESSION['flash']['name'] = 'この項目は必須です。';
        } else if (mb_strlen($_POST['name']) > 30) {
            $_SESSION['flash']['name'] = '30文字以内で入力してください。';
        }
        if (empty($_POST['age'])) {
            $_SESSION['flash']['age'] = 'この項目は必須です。';
        } else if (!in_array($_POST['age'],$age)) {
            $_SESSION['flash']['age'] = '値が不正です。';
        }
        if (empty($_POST['gender'])) {
            $_SESSION['flash']['gender'] = 'この項目は必須です。';
        }
        if (empty($_POST['contents_of_inquiry'])) {
            $_SESSION['flash']['contents_of_inquiry'] = 'この項目は必須です。';
        } else if (mb_strlen($_POST['contents_of_inquiry']) > 1000) {
            $_SESSION['flash']['contents_of_inquiry'] = '1000文字以内で入力してください。';
        }

        if (isset($_SESSION['flash']['name']) || isset($_SESSION['flash']['age']) || isset($_SESSION['flash']['gender']) || $_SESSION['flash']['contents_of_inquiry']) {
            header('Location:/php/index.php#contacts');
            exit();
        }        
    }
?>

<html>
    <head>
        <title>お問い合わせ-確認</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0" >
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
    <form action="complete.php" method="post" id="contacts_form">
                <table>
                    <tr>
                        <th id="name">お名前</th>
                        <td id="name_after">
                            <?php
                                echo $_POST["name"];
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th id="age">ご年齢</th>
                        <td id="age_after">
                            <?php
                                echo $_POST["age"];
                            ?>
                            
                        </td>
                    </tr>
                    <tr>
                        <th id="sex">性別</th>
                        <td id="sex_after">
                            <?php
                                echo $_POST["gender"];
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th id="contents_of_inquiry">お問い合わせ内容</th>
                        <td id="cof_after">
                            <?php
                                echo $_POST["contents_of_inquiry"];
                            ?>
                        </td>
                    </tr>
                </table>
            
                <p id="contacts_content_after">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div id="submit_div">
                    <input id="contacts_submit" name="submitBtn" type="submit" value="送信">
                    <button id="back" name="backBtn" type="button" onclick="history.back()">戻る</button>   
                </div>
            </form>
    </body>
</html>