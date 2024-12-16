<?php
    session_start();

    /*バリデーション=エラー*/
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $errors = [];
        
        if(empty($_POST['name'])){
            $errors['name'] = 'この項目は必須です。';
        }elseif(mb_strlen($_POST['name']) > 30){ /*mb_strlen:multi byte string length 文字数を返す関数*/
            $errors['name'] = '30文字以内で入力してください。';
        }

        if(empty($_POST['age'])){
            $errors['age'] = 'この項目は必須です。';
        }

        if(empty($_POST['sex'])){
            $errors['sex'] = 'この項目は必須です。';
        }

        if(empty($_POST['inquirytext'])){
            $errors['inquirytext'] = 'この項目は必須です。';
        }elseif(mb_strlen($_POST['inquirytext']) > 1000){
            $errors['inquirytext'] = '1000文字以内で入力してください。';
        }

        /*エラーがあれば入力画面に戻る*/
        if(count($errors) > 0){
            $_SESSION['errors'] = $errors;
            header('Location: work_index.php#jump_form');
            exit();
        }
    }else{
        header('Location: work_index.php');
        exit();
    }
?>

<html lang="ja">
    <head>
        <title>お問い合わせ-確認</title>
        <meta charset="utf=-8">
        <meta name="description" content="株式会社LWF">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="work_confirm.css">
    </head>
    <body>
        <!-- INQUIRY -->
        <div class="inquiry_box">
            <form method="post" action="work_complete.php">
                <table>
                    <tr>
                        <td class="tableheader">お名前</td>
                        <td class="data">
                            <p class="answer"><?php echo $_POST["name"]; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">ご年齢</td>
                        <td class="data">
                            <p class="answer"><?php echo $_POST["age"]; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">性別</td>
                        <td class="data">
                            <p class="answer"><?php echo $_POST["sex"]; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td class="tableheader">お問い合わせ内容</td>
                        <td class="data">
                            <p class="answer"><?php echo $_POST["inquirytext"]; ?></p>
                        </td>
                    </tr>
                </table>
                <p class="push_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button_area">
                    <input class="buttons" type="submit" value="送信">
                    <input class="buttons" type="button" value="戻る" onclick="history.back(-1)">
                </div>
            </form>
        </div>
    <script src="work.js"></script>
    </body>
</html>