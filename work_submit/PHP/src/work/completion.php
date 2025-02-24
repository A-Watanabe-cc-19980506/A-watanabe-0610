<html>  
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="php-css.css">
    </head>
    <body>
        <?php
            if($_SERVER['REQUEST_METHOD']!='POST'){
                header("location:http://localhost/php_work/input.php#contact");
                exit;
            }
        ?>
        <p class="completion-txt">お問い合わせいただき、誠にありがとうございました。</p>
        <a href="http://localhost/php_work/input.php">トップに戻る</a>
    </body>
   
</html>
