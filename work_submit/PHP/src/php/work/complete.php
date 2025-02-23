<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
} else {
    header('location:http://localhost:8080/php/work/work.php');
    exit();
}

?>
<html>
    <head>
        <title>お問い合わせ完了</title>
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
    <h2 class="h2_center" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="http://localhost:8080/php/work/work.php">トップへ戻る</a>
    </body>
</html>