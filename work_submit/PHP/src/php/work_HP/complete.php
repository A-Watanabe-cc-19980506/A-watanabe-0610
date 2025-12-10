<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: HPwork.php');
    exit;
}

if (
    empty($_POST['name']) ||
    empty($_POST['age']) ||
    empty($_POST['gender']) ||
    empty($_POST['content'])
) {
    header('Location: HPwork.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="HPwork.css">
</head>

<body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="http://localhost:8080/php/work_HP/HPwork.php">トップへ戻る</a>
</body>

</html>