<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    session_unset();
    session_destroy();
    header("Location: work.php");
    exit;
}

// SESSIONから値を取得
$name      = $_SESSION["name"]      ?? "";
$age       = $_SESSION["age"]       ?? "";
$gender    = $_SESSION["gender"]    ?? "";
$question  = $_SESSION["detail"]    ?? "";
$request   = $_SESSION["request"]   ?? "";
$is_public = $_SESSION["is_public"] ?? "0";

// DB接続ファイルを読み込む
require_once 'database.php';

// INSERTする
$sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request)
        VALUES (:name, :age, :gender, :question, :display_flg, :request)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name'        => $name,
    ':age'         => $age,
    ':gender'      => $gender,
    ':question'    => $question,
    ':display_flg' => $is_public,
    ':request'     => $request ?: null,
]);

session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./complete.css">
    <title>お問い合わせ-完了</title>
</head>

<body>
    <p class="contact-describe">お問い合わせいただき、誠にありがとうございました。</p>
    <a href="work.php">トップへ戻る</a>
</body>

</html>