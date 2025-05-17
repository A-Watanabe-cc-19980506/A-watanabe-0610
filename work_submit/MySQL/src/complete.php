<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location:work.php");
}

if ($_SESSION['Registration']) {
    require_once 'pdo.php';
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
    try {
        $sql = "INSERT INTO contact_info(name,age,gender,question,display_flg,request)
        VALUES ('$name','$age','$gender','$question','$display_flg','$request')";
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
        $h2_text = "お問い合わせいただき、誠にありがとうございました。";
    } catch (PDOException $e) {
        $h2_text = "エラーが発生しましたので、再度入力をお願い致します。";
    }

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
    <h2 class="sub_title" style="margin-top:50px"><?php echo $h2_text ?></h2>
    <a href="./work.php">トップへ戻る</a>
</body>

</html>