<?php

    session_start();

    // POST以外でのアクセスで入力画面にリダイレクト
    if($_SERVER["REQUEST_METHOD"] != "POST"){
        header('Location: work_main.php'); 
        exit;
    }

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    // トークンが一致しなかったら以下失敗
    die('お問い合わせの送信に失敗しました');
    }

    // セッションのflashメッセージをクリア
    $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);

    // 過去のPOSTデータをクリア
    $original = isset($_SESSION['original']) ? $_SESSION['original'] : [];
    unset($_SESSION['original']);
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>完了画面</title>
    <style>
        p{
            margin-top: 90px;
            margin-bottom: 20px;
            text-align: center;
            font-family: serif;
            font-weight: bold;
            font-size: 24px;
        }
    </style>
  </head>
  <body>
    <p>お問い合わせいただき、誠にありがとうございました。</p>
    <a href="work_main.php">トップへ戻る</a>
  </body>
</html>