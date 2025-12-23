<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: HP_sql_work.php');
    exit;
}

if (!isset($_SESSION['form'])) {
    header('Location: HP_sql_work.php');
    exit;
}

//DB接続
require_once '../db.php';

//sessionから値を取り出す
$name        = $_SESSION['form']['name'];
$age         = $_SESSION['form']['age'];
$gender      = $_SESSION['form']['gender'];
$question    = $_SESSION['form']['content'];
$request     = $_SESSION['form']['request'];
$display_flg = $_SESSION['form']['display_flg'];

//INSERT文
$sql = "
INSERT INTO contact_info
(name, age, gender, question, display_flg, request)
VALUES
(:name, :age, :gender, :question, :display_flg, :request)
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name'        => $name,
    ':age'         => $age,
    ':gender'      => $gender,
    ':question'    => $question,
    ':display_flg' => $display_flg,
    ':request'     => $request,
]);

// 二重登録防止、使い終わったら削除
unset($_SESSION['form']);

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="HP_sql_work.css">
</head>

<body>
    <h2 class="sub_title complete_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="HP_sql_work.php">トップへ戻る</a>
</body>

</html>