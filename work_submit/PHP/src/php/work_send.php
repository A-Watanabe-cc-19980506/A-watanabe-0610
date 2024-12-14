<?php
    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        header('Location: work_index.php');
        exit();
    }
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work_php.css">
    </head>
    <body>
        <form action="work_index.php" method="POST" class="form-main">
        <h2 class="sub" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="http://localhost:8080/php//work_index.php">トップへ戻る</a>
    </body>
</html>
