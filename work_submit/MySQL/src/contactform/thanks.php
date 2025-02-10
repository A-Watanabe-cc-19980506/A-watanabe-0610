<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contactform/contact.php');
    exit;
}

// セッションデータを削除
unset($_SESSION['error']);

?>

<?php
$host = 'mysql-db-1';  // MySQLコンテナの名前（ホスト名）
$dbname = 'database';      // 使用するデータベース名
$username = 'root';    // MySQLのユーザー名
$password = 'password';    // MySQLのパスワード

try {
    // PDOインスタンスを作成
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4;port=3306";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // エラーモードを例外に設定
    ]);
} catch (PDOException $e) {
    die("データベース接続エラー: " . $e->getMessage()); // 接続エラー時に停止
}
?>

<?php

// POSTデータの取得
$name = isset($_POST['name']) ? $_POST['name'] : null;
$age = isset($_POST['age']) ? $_POST['age'] : null;
$gender = isset($_POST['gender']) ? $_POST['gender'] : null;
$question = isset($_POST['question']) ? $_POST['question'] : null;
$request = isset($_POST['request']) ? $_POST['request'] : null;
$display_flg = (isset($_POST['display_flg']) && $_POST['display_flg'] == "1") ? 1 : 0;


try {

    // SQL準備
    $stmt = $pdo->prepare("INSERT INTO contact_info (name, age, gender, question, display_flg, request) 
        VALUES (:name, :age, :gender, :question, :display_flg, :request)");

    // 値のバインド
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_STR);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindParam(':question', $question, PDO::PARAM_STR);
    $stmt->bindParam(':display_flg', $display_flg, PDO::PARAM_INT);
    $stmt->bindParam(':request', $request, PDO::PARAM_STR);

    // クエリ実行
    $stmt->execute();
} catch (PDOException $e) {
    echo "エラーが発生しました: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>お問い合わせ-完了</title>
</head>

<body>
    <div class="thanks">
        <p class="font_change confirm_thanks">お問い合わせいただき、誠にありがとうございました。</p>
    </div>
    
    <a href="/contactform/contact.php">トップへ戻る</a>


</body>

</html>