<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: work.php");
    exit;
}

    $_SESSION['form_data'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'content' => $content,
];
?>




<html>

<head>
    <title>お問合せ完了</title>

    <link rel="stylesheet" href="work.css">
</head>

<body>
    <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>