<?php
    session_start();


    if (count($_POST) === 0) {
        header('Location:/mysql/index.php');
        exit();
    }

    $token = isset($_POST['token']) ? $_POST['token'] : "";
    $session_token = isset ($_SESSION['token']) ? $_SESSION['token'] : "";
    unset($_SESSION['token']);

    $name = $_POST['name'];
    $age = $_POST['age'];
    $age_array = [1,2,3,4,5,6,7];
    if (in_array($age,$age_array)) {
        $age = $_POST['age'];
    } else {
        $age = 1;
    }
    $gender = $_POST['gender'];
    if ($_POST['gender'] == 0 || $_POST['gender'] == 1 ){
        $gender = $_POST['gender'];
    } else {
        $gender = 0;
    }
    $question = $_POST['question'];
    $display_fig = $_POST['display_fig'];
    if ($_POST['display_fig'] == 1){
        $display_fig = 1;
    } else {
        $display_fig = 0;  
    }
    $request = $_POST['request'];

    require_once ('db_connect.php');

    if ($token != "" && $token == $session_token) {
        try {
            $dbh = db_connect();

            $dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO contact_info (name, age, gender, question, display_fig, request) VALUES (:name, :age, :gender, :question, :display_fig, :request)";

            $stmt = $dbh->prepare($sql);

            $param = array(':name' => $name, ':age' => $age, ':gender' => $gender, ':question' => $question,'display_fig' => $display_fig, ':request' => $request);

            $stmt->execute($param);

            $dbh = null;

        } catch (PDOException $e) {
            header('Content-Type: text/plain; charset=UTF-8', true, 500);
            exit($e->getMessage());
        }
    } else {
        header('Location:/mysql/index.php#contacts');
    }
?>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0" >
        <link rel="stylesheet" href="complete.css">
    </head>
    <body>
        <h2 class="complete_text">お問い合わせいただき、誠にありがとうございました。</h2>
        <a class="back_top" href="index.php">トップへ戻る</a>
    </body>
</html>