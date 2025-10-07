<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

$form = $_SESSION['form'];

unset($_SESSION['form'], $_SESSION['errors'], $_SESSION['old']);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php" class="sub_link">トップへ戻る</a>
</body>

</html>