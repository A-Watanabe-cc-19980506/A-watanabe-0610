<?php
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: confirm.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ完了</title>
    <style type="text/css">
        body {
            font-family: Serif;
            font-size; 16px;
            margin-top: 50px;
        }
        h3 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h3>お問い合わせいただき、誠にありがとうございました。</h3>
    <a href="work.php#inquiry_link">トップへ戻る</a>
</body>
</html>