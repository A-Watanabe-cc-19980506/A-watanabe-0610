<?php
    session_start();

    /*POST以外の形式でアクセスすると入力画面にリダイレクトする*/
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $name = $_POST['name'];
        $age = $_POST['age'];
        $sex = $_POST['sex'];
        $inquirytext = $_POST['inquirytext'];
    }else{
        header('Location: work_index.php');
        exit();
    }
?>

<html lang="ja">
    <head>
        <title>お問い合わせ-完了</title>
        <meta charset="utf=-8">
        <meta name="description" content="株式会社LWF">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="work_complete.css">
    </head>
    <body>
        <h2 class="text_thanks">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href=http://localhost:8080/php/work_index.php>トップへ戻る</a>
    </body>
</html>