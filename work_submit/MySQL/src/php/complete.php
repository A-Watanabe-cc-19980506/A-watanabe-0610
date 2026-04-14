<?php
session_start();
// リクエストがPOSTメソッド以外の時は最初の画面にリダイレクト
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php');
    exit;
}
// トークンが違うとリダイレクト
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
    header('Location: work.php');
    exit;
}
// 戻るボタンを押したときにフォームの内容を一時セッションに保存して入力画面に戻る
if (isset($_POST['back'])) {
    header('Location: work.php#3_link');
    exit;
}
// SESSIONのリセット
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="/php/complete.css">
</head>
<body>
    <h2 class="ThanksText">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>

