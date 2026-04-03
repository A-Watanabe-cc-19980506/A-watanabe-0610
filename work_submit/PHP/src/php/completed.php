<?php
    session_start();
    $_SESSION = $_POST;
    if(empty($_POST)){
        header("Location:work.php#ask_link");
        exit();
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
        <h2 class="bold_title">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php#ask_link">トップへ戻る</a>
    </body>
</html>