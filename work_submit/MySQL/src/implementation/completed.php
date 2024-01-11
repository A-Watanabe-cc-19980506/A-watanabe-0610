<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: work.php');
    exit;
}

try {
    $dsn = 'mysql:dbname=database;host=db;charset=utf8';
    $user = 'root';
    $password = 'password';

    $PDO = new PDO($dsn, $user, $password);
    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // セッションからデータを取得
    $name = $_SESSION["name"];
    $age = $_SESSION["age"];
    $gender = $_SESSION["gender"];
    $question = $_SESSION["question"];
    $display_flg = $_SESSION["display_flg"];
    $request = $_SESSION["request"];

    // データベースへの挿入処理
    if (!isset($_SESSION['inserted'])) {
        $sql = "INSERT INTO  inquiry_list (name, age, gender, question, display_flg, request, created_at, updated_at)
                VALUES (:name, :age, :gender, :question, :display_flg, :request, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)";
        $stmt = $PDO->prepare($sql);
        $params = array(
            ':name' => $name,
            ':age' => $age,
            ':gender' => $gender,
            ':question' => $question,
            ':display_flg' => $display_flg,
            ':request' => $request
        );
        $stmt->execute($params);

        $_SESSION['inserted'] = 1;
    }
} catch (PDOException $e) {
    exit('データベースに接続できませんでした。' . $e->getMessage());
} finally {
    $PDO = null; // データベース接続を閉じる
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
</head>
<body>
    <h2 class="sub_title completed_text">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>
</html>