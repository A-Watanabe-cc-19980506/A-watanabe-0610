<?php
    if($_SERVER['REQUEST_METHOD']!='POST'){
        header("location:http://localhost:8080/work/input.php#contact");
        exit;
    }
?>
<html>  
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="php-css.css">
    </head>
    <body>
        
        <p class="completion-txt">お問い合わせいただき、誠にありがとうございました。</p>
        <a href="http://localhost:8080/work/input.php#contact">トップに戻る</a>
    </body>
   
</html>
