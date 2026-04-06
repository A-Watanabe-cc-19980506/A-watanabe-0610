<?php
    session_start();
    if ( $_SERVER["REQUEST_METHOD"] != 'POST' ) {
        header("Location:work.php#ask_link");
        exit();
    }
    if ( !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '') ) {
        header('Location: work.php#ask_link');
        exit;
    }
    session_destroy();
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>お問い合わせ-完了</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
        <div class="completed">
            <h2 class="bold_title">お問い合わせいただき、誠にありがとうございました。</h2>
            <a href="work.php#ask_link">トップへ戻る</a>
        </div>
    </body>
</html>