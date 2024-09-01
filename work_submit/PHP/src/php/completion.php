<?php
// 確認画面や完了画面の先頭に以下の処理を追加します。

session_start();

// POST形式でない場合、入力画面にリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php#contact");
    exit();
}
?>

<head>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <h2 class="completion_title">
    お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="index.php#contact" class="completion_back">トップへ戻る</a>
</body>
