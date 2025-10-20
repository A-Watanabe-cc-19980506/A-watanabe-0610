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
    <title>お問い合わせ-完了</title>
    <style type="text/css">
        body {
            font-family: Serif;
            font-size: 16px;
            margin-top: 100px;
        }
        h2 {
            text-align: center;
        }
        a {
            font-family: "ゴシック";
        }
    </style>
</head>
<body>
    <h2>お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>
</html>