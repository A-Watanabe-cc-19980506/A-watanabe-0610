<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: work.php');
    exit;
}

if (empty($_SESSION['form'])){
    header('Location: work.php');
    exit;
}
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//     if (empty($_SESSION['form'])){
//         header('Location: work.php');
//         exit;
//     }

    $genderList = [
        '男性' => 1,
        '女性' => 2
    ];

    // $name = $_POST['name'] ?? '';
    // $age = $_POST['age'] ?? '';
    // $gender = $_POST['gender'] ?? '';
    // $question = $_POST['question'] ?? '';
    // $request = $_POST['request'] ?? '';

    $form = $_SESSION['form'];

    $name = $form['name'];
    $age = $form['age'];
    $gender = $genderList[$form['gender']] ?? null;
    $question = $form['question'];
    $display_flg = $form['display_flg'];
    $request = $form['request'];

    require_once 'db.php';

    $sql = 'INSERT INTO contact_info (name, age, gender, question, display_flg, request)
            VALUES (:name, :age, :gender, :question, :display_flg, :request)';

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':age', $age);
    $stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindValue(':question', $question);
    $stmt->bindValue(':display_flg', $display_flg);
    $stmt->bindValue(':request', $request);

    $stmt->execute();

    unset($_SESSION['form']);

    $_SESSION['completed'] = true;
    
    // header('Location: complete.php');
    // exit;
//}

if (empty($_SESSION['completed'])) {
    header('Location: work.php');
    exit;
}

unset($_SESSION['completed']);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>お問い合わせ-完了</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <h2 class="sss">お問い合わせいただき、誠にありがとうございました。</h2>
        <a href="work.php">トップへ戻る</a>
    </body>
</html>