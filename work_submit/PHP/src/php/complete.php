<?php
    if (count($_POST) === 0) {
        header('Location:/php/index.php#contacts');
    }
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0" >
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
        <a class="back_top" href="index.php">トップへ戻る</a>
    </body>
</html>