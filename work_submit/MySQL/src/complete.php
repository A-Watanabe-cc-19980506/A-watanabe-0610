<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php?id=#section3');
}

require "mysql_connect.php";
try {
    $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg)
            VALUES (:name, :age, :gender, :question, :request, :display_flg)";
    $stmt = $dbh->prepare($sql);    
    $stmt->bindValue(':name', $_SESSION['name']);
    $stmt->bindValue(':age', $_SESSION['age']);
    $stmt->bindValue(':gender', $_SESSION['gender']);
    $stmt->bindValue(':question', $_SESSION['contact']);
    $stmt->bindValue(':display_flg', $_SESSION['display_flg']);
    $stmt->bindValue(':request', $_SESSION['request']);
    $stmt->execute();
    $dbh = null;
} catch (PDOException $e) {
    header('Location: work.php?id=#section3');
}
?>
<html>

<head>
    <title>お問い合わせ完了</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
</head>

<body>
    <h2 class="sub-title font-serif" style="margin-top:50px;">
        お問い合わせいただき、誠にありがとうございました。
    </h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>
<?php
session_destroy();
?>