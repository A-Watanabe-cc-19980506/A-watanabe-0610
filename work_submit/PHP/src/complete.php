<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

unset($_SESSION['old']);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>送信完了</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <main>
        <section class="section-block">
            
            <p class="confirm-message">お問い合わせいただき、誠にありがとうございました。</p>

            <div class="contact-wrapper">
                    <a href="index.php">トップへ戻る</a>
            </div>
        </section>
    </main>

</body>
</html>