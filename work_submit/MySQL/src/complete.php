<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location:work.php");
}
require_once 'pdo.php';
if ($_SESSION['Registration']) {
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbh->query("SHOW TABLES LIKE 'contact_info'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    //テーブルが存在しなかったら作成する。
    if (!$result) {
        $create_table_query = "CREATE TABLE contact_info (
        id int AUTO_INCREMENT NOT NULL PRIMARY KEY,
        name char(30) NOT NULL,
        age int(1) NOT NULL,
        gender int(1) NOT NULL,
        question text NOT NULL,
        display_flg boolean NOT NULL,
        request text
    )";
    }
    $_SESSION["value"]["name"] = $_POST["name"];
    $_SESSION["value"]["age"] = $_POST["age"];
    $_SESSION["value"]["gender"] = $_POST["gender"];
    $_SESSION["value"]["content"] = $_POST["content"];
    $_SESSION["value"]["display_flg"] = $_POST["display_flg"];
    $_SESSION["value"]["request"] = $_POST["request"];
    $name = $_SESSION["value"]["name"];
    $age = $_SESSION["value"]["age"];
    $gender = $_SESSION["value"]["gender"];
    $question = $_SESSION["value"]["content"];
    $display_flg = $_SESSION["value"]["display_flg"];
    $request = $_SESSION["value"]["request"];


    $sql = "INSERT INTO contact_info(name,age,gender,question,display_flg,request)
    VALUES ('$name','$age','$gender','$question','$display_flg','$request')";

    $stmt = $dbh->prepare($sql);
    $stmt->execute();
    $_SESSION['Registration'] = false;
}
unset($_SESSION["value"]["name"]);
unset($_SESSION["value"]["age"]);
unset($_SESSION["value"]["gender"]);
unset($_SESSION["value"]["content"]);
unset($_SESSION["value"]["display_flg"]);
unset($_SESSION["value"]["request"]);
unset($_SESSION['Registration']);
?>
<html>

<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <h2 class="sub_title" style="margin-top:50px">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="./work.php">トップへ戻る</a>
</body>

</html>