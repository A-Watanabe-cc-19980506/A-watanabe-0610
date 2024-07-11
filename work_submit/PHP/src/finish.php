<?php
// post形式でアクセスされた時は入力画面にリダイレクト
session_start();
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ./work.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <link rel="stylesheet" href="./finish.css">
    <title>完了画面</title>
</head>

<body>
    <main>
        <h1 class="responce">お問い合わせいただき、誠にありがとうございました。</h1>
        <h2 class="back">
            <a href="./work.php">トップへ戻る</a>
        </h2>
    </main>
</body>
</html>