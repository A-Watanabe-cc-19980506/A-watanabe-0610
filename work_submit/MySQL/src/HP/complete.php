<?php
session_start();
require_once 'db_connect.php'; // DB接続

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /HP/work.php');
    exit();
}

// 完了画面用トークンを取得
$session_token_complete = isset($_SESSION['csrf_token_complete']) ? $_SESSION['csrf_token_complete'] : null;
// トークンがない場合
if (empty($session_token_complete)) {
    $_SESSION['flash']['error_summary'] = '処理を完了できませんでした。';
    header('Location: /HP/work.php');
    exit();
}
unset($_SESSION['csrf_token_complete']);


// セッションからフォームデータを取得 
$form_data = $_SESSION['form_data'] ?? [];
// セッションデータがない場合の処理
if (empty($form_data)) {
    $_SESSION['flash']['error_summary'] = '登録データが見つかりません。';
    header('Location: /HP/work.php');
    exit();
}

$name = isset($form_data['name']) ? $form_data['name'] : "";
$age = isset($form_data['age']) ? $form_data['age'] : "";
$gender = isset($form_data['sex']) ? $form_data['sex'] : ""; // キー名は'sex'
$question =  isset($form_data['question']) ? $form_data['question'] : "";
$request = isset($form_data['request']) ? $form_data['request'] : "";
$display_flg = (isset($form_data['display_flg']) && $form_data['display_flg'] == '1') ? 1 : 0;
$pdo = null;


try {
    $pdo = dbConnect();
    $sql = "INSERT INTO contact_info (name, age, gender, question, display_flg, request) VALUES (:name, :age, :gender, :question, :display_flg, :request)";
    $stmt = $pdo->prepare($sql);
    // バインド処理
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':age', $age, PDO::PARAM_STR);
    $stmt->bindValue(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindValue(':question', $question, PDO::PARAM_STR);
    $stmt->bindValue(':display_flg', $display_flg, PDO::PARAM_INT);
    $stmt->bindValue(':request', $request, PDO::PARAM_STR);
    $stmt->execute();

    unset($_SESSION['form_data']); // セッションデータを削除
} catch (PDOException $e) {
    echo "データの登録に失敗しました: " . $e->getMessage();
} finally {
    $pdo = null;
}
?>

<head>
        <link rel="stylesheet" href="work.css">
</head>

<html>
<h2 id="complete">お問い合わせいただき、誠にありがとうございました。</h2>
<a  class="return_top" href="/HP/work.php">トップへ戻る</a>
</html>