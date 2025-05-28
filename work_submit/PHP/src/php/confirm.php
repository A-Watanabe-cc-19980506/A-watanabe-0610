<?php
session_start();

$name = validateData("name");
$age = validateData("age");
$gender = validateData("gender");
$message = validateData("message");

function validateData($key){
    if(is_null($_POST[$key]) || empty($_POST["$key"]) || !is_string($_POST["$key"])){
        $_SESSION["$key"] = $_POST["$key"];
        $_SESSION["error_".$key] = 1;
        return "";
    }else{
        $_SESSION["$key"] = $_POST["$key"];
        $_SESSION["error_".$key] = 0;
        return $_POST["$key"];
    }
}
?>

<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-確認</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="confirm.css">
    </head>
    <body>
    <div class="contact">
        <form action="complete.php" method="post">
            <table class="form">
                <tr>
                    <th class="form_left">お名前</th>
                    <td>
                        <p class="form_text"><?php echo $name; ?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">ご年齢</th>
                    <td>
                        <p class="form_text"><?php echo $age; ?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">性別</th>
                    <td>
                        <p class="form_text"><?php echo $_POST['gender'] === '0' ? '男性' : '女性'; ?></p>
                    </td>
                </tr>
                <tr>
                    <th class="form_left">お問い合わせ内容</th>
                    <td>
                        <p class="form_text"><?php echo $message; ?></p>
                    </td>
                </tr>
            </table>
            <div class="check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
            <div class="btn_box">
                <button type="submit" class="btn4">送信</button>
                <button type="button" class="btn4" onclick="history.back();">戻る</button>
            </div>
        </form>
    </div>
    </body>
</html>