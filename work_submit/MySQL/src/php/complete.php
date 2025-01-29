<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $details = $_POST["details"];
    $request = $_POST["request"];
    $publish = $_POST["publish"];
    
    session_start();
    if ($_SESSION['noreload'] == filter_input(INPUT_POST, 'noreload')) {
        $_SESSION['noreload'] = '';

    require_once('db_connect.php');
    $sql = "INSERT INTO contact_info(name, age, gender,question,display_flg,request )
            VALUES ('$name', '$age','$gender','$details','$publish','$request' )";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $pdo = null;
}
}else {
    header("Location: work.php");
    exit;
}


?>

<html>

<head>
    <link rel="stylesheet" href="css/confirn.css">
    <title>お問い合わせ-完了</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
</head>

<body>
    <h2 class="thanks">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>