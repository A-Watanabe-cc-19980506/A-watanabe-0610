<?php
if($_SERVER['REQUEST_METHOD'] !=='POST'){
    header('Location: work.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>送信完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <div class="inquiry">
            <h2 class="lwf_link_h2">お問い合わせありがとうございました。</h2>
            <p class="footer_text"><a href="work.php">トップに戻る</a></p>
        </div>
    </body>
    </html>