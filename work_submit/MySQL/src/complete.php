<?php
session_start();
require_once('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
}

if (!isset($_SESSION['posted_data'])) {
    header("Location: index.php");
    exit;
}

if (!empty($_SESSION['completed'])) {
    $already_completed = true;
} else {
    $data = $_SESSION['posted_data'];
    $name = $data['name'];
    $age = (int) $data['age'];
    $gender = $data['gender'];
    $content = $data['content'];
    $request = $data['request'];
    $display_flg = (int) $data['display_flg'];

    $gender_value = ($gender === '男性') ? 1 : 2;

    if ($_SESSION['posted_data']['gender'] == '男性') {
        $gender_value = 1;
    } else {
        $gender_value = 2;
    }

    //SQL文
    $name = htmlspecialchars($_SESSION['posted_data']['name'], ENT_QUOTES, 'UTF-8');
    $age = intval(htmlspecialchars($_SESSION['posted_data']['age'], ENT_QUOTES, 'UTF-8'));
    $gender = htmlspecialchars($_SESSION['posted_data']['gender'], ENT_QUOTES, 'UTF-8');
    $content = htmlspecialchars($_SESSION['posted_data']['content'], ENT_QUOTES, 'UTF-8');
    $request = htmlspecialchars($_SESSION['posted_data']['request'], ENT_QUOTES, 'UTF-8');
    $display_flg = intval(htmlspecialchars($_SESSION['posted_data']['display_flg'], ENT_QUOTES, 'UTF-8'));

    $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flg) VALUES (:name, :age, :gender, :question, :request, :display_flg)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(':name' => $name, ':age' => $age, ':gender' => $gender_value, ':question' => $content, ':request' => $request, ':display_flg' => $display_flg));

    $_SESSION['completed'] = true;
}
?>
<html>

<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="complete.css">
</head>

<body>
    <h2 class="sub_title" class="to_complete">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="index.php">トップへ戻る</a>
</body>

</html>