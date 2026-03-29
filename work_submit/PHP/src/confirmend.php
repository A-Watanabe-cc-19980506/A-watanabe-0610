<?php
session_start();

// POSTじゃなければ入力ページ
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

// 完了画面が表示されたらセッションをクリア
$_SESSION = array();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ-完了</title>
    <style>
        body {
            margin: 40px;
            padding-top: 20px;
            font-family: serif;
        }
        .message {
            text-align: center;
            margin-top: 50px;
            font-size: 1.2rem;
            font-weight: bold;
        }
        .top-link {
            display: inline-block;
            margin-top: 40px;
            color: blue;
            text-decoration: underline;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <h2 class="message">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php" class="top-link">トップへ戻る</a>

</body>
</html>