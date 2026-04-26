<?php
session_start();
// リクエストがPOSTメソッド以外の時は最初の画面にリダイレクト
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php');
    exit;
}
// トークンが違うとリダイレクト
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['token'] ?? '')) {
    header('Location: work.php');
    exit;
}
// 戻るボタンを押したときにフォームの内容を一時セッションに保存して入力画面に戻る
if (isset($_POST['back'])) {
    header('Location: work.php');
    exit;
}
// データの受け取り
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$question = $_POST['content'] ?? '';
$flg = $_POST['display_flg'] ?? '';
$request = $_POST['request'] ?? '';
// データーベースの読み込み
require_once('db_connect.php');
try {
    // データーベースに接続
    $dbh = db_connect();
    // データの追加
    $sql = "INSERT INTO contact_info(name, age, gender, question, display_flg, request
    )VALUES(:name, :age, :gender, :question, :display_flg, :request)";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindParam(':question', $question, PDO::PARAM_STR);
    $stmt->bindParam(':display_flg', $flg, PDO::PARAM_INT);
    $stmt->bindParam(':request', $request, PDO::PARAM_STR);
    $stmt -> execute();
    // 二重登録防止のリダイレクト
    header('Location: complete.php');
    exit;
}catch(PDOException $e) {
    error_log($e->getMessage());
    exit("システムエラーが発生しました。時間をおいて再度お試しください。");
}
// SESSIONのリセット
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="/php/complete.css">
</head>
<body>
    <h2 class="ThanksText">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>
</html>