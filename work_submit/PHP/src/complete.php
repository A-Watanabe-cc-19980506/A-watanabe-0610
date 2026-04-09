<?php
session_start();

// POSTじゃなければ入力ページ
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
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
    <link rel="stylesheet" href="work.css">
</head>
<body class="confirm-page-body">
    <h2 class="message">お問い合わせいただき、誠にありがとうございました。</h2>
    <!-- 指示外だがページ遷移の為に実装 -->
    <a href="work.php" class="top-link">トップへ戻る</a>    
</body>
</html>