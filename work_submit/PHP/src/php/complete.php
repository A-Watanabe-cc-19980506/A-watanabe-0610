<?php
session_start();

//POST形式以外でのアクセスを入力画面のリダイレクトにする
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: work.php');
    exit;
}

//セッションにデータがあるか確認
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $content = $_POST["content"];
} else {
    header("Location: work.php");
    exit();
}

//上記で使用したセッションを破棄
$_SESSION = [];
session_destroy();
?>

<html>
<head>
    <link rel="stylesheet" href="work.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ-完了</title>
</head>
<body>
    <div class="margin_div">
    <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
    </div>
    <a href="http://localhost:8080/php/work.php">トップへ戻る</a>
</body>
</html>
