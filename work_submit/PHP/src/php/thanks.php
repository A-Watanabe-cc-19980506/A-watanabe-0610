<?php
session_start();
// POST以外でアクセスすると入力画面へ戻る
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('Location: ./index.php#form_link');
    exit();
}
?>

<html>
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="confirm_thanks.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <p class="thanks_msg"><b>お問い合わせいただき、誠にありがとうございました。</b></p>
        <a href="index.php#form_link">トップへ戻る</a>
    </body>
</html>