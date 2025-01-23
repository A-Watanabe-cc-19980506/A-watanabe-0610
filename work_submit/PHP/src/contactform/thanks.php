<?php
session_start();

// POST以外のリクエストは入力画面にリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contactform/contact.php');
    exit;
}

// 必要なセッションデータがない場合も入力画面にリダイレクト
if (empty($_SESSION['form_data'])) {
    header('Location: /contactform/contact.php');
    exit;
}

// セッションデータを削除
unset($_SESSION['form_data']);
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>お問い合わせ-完了</title>
</head>

<body>
    <div class="thanks">
        <p class="font_change confirm_thanks">お問い合わせいただき、誠にありがとうございました。</p>
    </div>
    
    <form method="get" action="/contactform/contact.php">
    <button type="submit">トップへ戻る</button>
</form>


</body>

</html>