<?php
    session_start();
    if ( $_SERVER["REQUEST_METHOD"] == 'GET' ) {
        header("Location:work.php#ask_link");
        exit();
    }
    if ( $_POST['regist'] == 'registed') {
        session_destroy();
        header('Location: work.php#ask_link');
        exit;
    }
    if ( $_SERVER["REQUEST_METHOD"] != 'POST' ) {
        header("Location:work.php#ask_link");
        exit();
    }
    if ( !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '') ) {
        header('Location: work.php#ask_link');
        exit;
    }
    if( $_SESSION['regist'] == 'no' ) {
        $name= $_SESSION['name'];
        $age = $_SESSION['age'];
        $gender = $_SESSION['gender'];
        $question = $_SESSION['question'];
        $display_flg = $_SESSION['display_flg'];
        $request = $_SESSION['request'];

        $dsn = 'mysql:host=db; dbname=database; charset=utf8';
        $user = 'user';
        $pass = 'password';

        $dbh  = new PDO($dsn,$user,$pass);

        $sql = (
            "insert into contact_info
            (name,age,gender,question,display_flg,request)
            values
            (:name,:age,:gender,:question,:display_flg,:request)"
        );
        
        $stmt = $dbh->prepare($sql);

        $stmt -> bindValue(':name', $name,PDO::PARAM_STR);
        $stmt -> bindValue(':age', $age,PDO::PARAM_INT);
        $stmt -> bindValue(':gender', $gender,PDO::PARAM_INT);
        $stmt -> bindValue(':question', $question,PDO::PARAM_STR);
        $stmt -> bindValue(':display_flg', $display_flg,PDO::PARAM_BOOL);
        $stmt -> bindValue(':request', $request,PDO::PARAM_STR);
        $stmt -> execute();
        $_SESSION['regist'] = 'yes';
    }
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>お問い合わせ-完了</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
        <div class="completed">
            <h2 class="bold_title">お問い合わせいただき、誠にありがとうございました。</h2>
            <form method="post" name="TOP" action="completed.php"> 
                <input type="hidden" name="regist" value="registed"> 
            </form>
            <a href="javascript:TOP.submit()">トップへ戻る</a>
        </div>
    </body>
</html>