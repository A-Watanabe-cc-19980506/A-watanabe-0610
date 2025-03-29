<?php
//完了画面に直接アクセスしている場合には、入力画面にリダイレクト
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work_php.css">
</head>

<body>
    <h2 class="completion_title">お問い合わせいただき、誠にありがとうございました</h2>
    <a class="back_menu" href="index.php">トップへ戻る</a>
</body>

</html>