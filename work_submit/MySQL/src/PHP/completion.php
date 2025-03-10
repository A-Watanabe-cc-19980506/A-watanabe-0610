<?php
    session_start();
    if($_SERVER['REQUEST_METHOD']!='POST'){
        header("location:http://localhost:8080/php/input.php#contact");
        exit;
    }
    require_once('db_connect.php');
    try{
        $name = $_SESSION['name'];
        $age = intval($_SESSION['age']);
        $gender = intval($_SESSION['gender']);
        $question = $_SESSION['question'];
        $flg = isset($_SESSION['display_flg']) && $_SESSION['display_flg'] == 1 ? 1 : 0;
        $request = $_SESSION['request'];

        $stmt = $pdo->prepare('INSERT INTO contact_info (name,age,gender,question,display_flg,request) VALUES (:name,:age,:gender,:question,:display_flg,:request)');
        
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':age', $age, PDO::PARAM_INT);
        $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
        $stmt->bindParam(':question', $question, PDO::PARAM_STR);
        $stmt->bindValue(':display_flg', $flg, PDO::PARAM_INT);
        $stmt->bindParam(':request', $request, PDO::PARAM_STR);
        
        $result = $stmt->execute();
        $stmt->errorInfo();
    
        session_unset();
        session_destroy();
    }catch (PDOException $e) { 
        echo $e->getMessage();
    }
   
?>
<html>  
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="../CSS/php-css.css">
    </head>
    <body>
        
        <p class="completion-txt">お問い合わせいただき、誠にありがとうございました。</p>
        <a href="http://localhost:8080/php/input.php">トップに戻る</a>
    </body>
   
</html>
