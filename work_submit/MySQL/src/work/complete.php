<?php
session_start();
require_once('db.php');
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: work.php");
    exit;
}
$session_name = $_SESSION['session_name'];
$session_age = $_SESSION['session_age'];
$session_gender = $_SESSION['session_gender'];
$session_content = $_SESSION['session_content'];
$session_check = $_SESSION['session_check'];
$session_request = $_SESSION['session_request'];
if(!empty($session_name) && !empty($session_age) && !empty($session_gender) && !empty($session_content)){
    $sql = 'INSERT INTO contact_info(name,age,gender,question,display_flg,request) VALUES(:name,:age,:gender,:question,:display_flg,:request)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $session_name);
    $stmt->bindValue(':age', $session_age);
    $stmt->bindValue(':gender', $session_gender);
    $stmt->bindValue(':question', $session_content);
    $stmt->bindValue(':display_flg', $session_check);
    $stmt->bindValue(':request', $session_request);
    $stmt->execute();
}
if(empty($session_name)){
    header("Location: work.php");
}
if(empty($session_age)){
    header("Location: work.php");
}
if(empty($session_gender)){
    header("Location: work.php");
}
if(empty($session_content)){
    header("Location: work.php");
}
session_destroy();
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="complete.css">
    </head>
    <body>
        <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。
        </h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>