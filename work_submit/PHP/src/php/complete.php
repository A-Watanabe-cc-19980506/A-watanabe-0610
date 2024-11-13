<?php
    session_start();

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        var_dump(3);
        header('Location: work.php');
        exit;
     }

    unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="./work.css" />
</head>
<body>
    <div class="center">
        <p>お問い合わせいただき、誠にありがとうございました。</p>
    </div>
        <a href="./work.php">トップへ戻る</a>
</body>
</html>