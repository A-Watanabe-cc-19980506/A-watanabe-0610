<?php
session_start();
if (!isset($_SESSION['form'])) {
    header("Location: index.php");
    exit;
}

//db_connect.phpの読み出し(データベースの接続)
require_once 'db_connect.php';

// ここでメール送信処理やDB保存可能
$form = $_SESSION['form'];
$name = $form['name'];
$age = $form['age'];
$gender = $form['gender'];
$content = $form['content'];
$display_flg = $form['display_flg'];
$request = $form['request'];

try {
    if ($form['gender'] === 'male') {
        $genderValue = 1;
    } elseif ($form['gender'] === 'female') {
        $genderValue = 2;
    } else {
        $genderValue = null;
    }
    $stmt = $pdo->prepare(
        "INSERT INTO contact_info (name,age,gender,content,display_flg,request)
         VALUES ( :name, :age, :gender, :content, :display_flg, :request)"
    );
    $stmt->bindValue(':name', $form['name']);
    $stmt->bindValue(':age', $form['age']);
    $stmt->bindValue(':gender', $genderValue);
    $stmt->bindValue(':content', $form['content']);
    $stmt->bindValue(':display_flg', $form['display_flg']);
    $stmt->bindValue(':request', $form['request']);
    $stmt->execute();
} catch (Exception $e) {
    exit('DBエラー：' . $e->getMessage());
}
// 二重登録防止
unset($_SESSION['form']);
$_SESSION['completed'] = true;

if ($_SESSION['token'] !== $_POST['token']) {
    unset($_SESSION['form']);
    unset($_SESSION['errors']);
    unset($_SESSION['old']);
    exit;
}
session_destroy()
    ?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="work.css">
    <title>お問い合わせ完了</title>
</head>

<body>
    <!--完了画面-->
    <h2 class="sub_title to_complete">お問い合わせいただき、誠にありがとうございました。</h2><br>
    <a href="index.php">トップへ戻る</a>
    <script src="work.js"></script>
</body>

</html>