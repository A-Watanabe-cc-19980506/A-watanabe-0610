<?php
session_start();
require_once('db_connect.php'); 
require_once('functions.php');

// POST以外のリクエスト、またはセッションにデータがない場合は入力ページに戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['form_data'])) {
    header('Location: work.php');
    exit();
}

// セッションからフォームデータを取得
$name = $_SESSION['form_data']['name'] ?? '';
$age_str = $_SESSION['form_data']['age'] ?? ''; // 文字列として取得
$gender = $_SESSION['form_data']['gender'] ?? '';
$question = $_SESSION['form_data']['content'] ?? ''; // contentとquestionを正しくマッピング
$request = $_SESSION['form_data']['request'] ?? '';
$display_flag = $_SESSION['form_data']['display_flg'] ?? '0';

// 年齢をデータベースに保存できる数値に変換
$age_int = 0;
switch($age_str) {
    case '20歳未満': $age_int = 1; break;
    case '20歳~29歳': $age_int = 2; break;
    case '30歳~39歳': $age_int = 3; break;
    case '40歳~49歳': $age_int = 4; break;
    case '50歳~59歳': $age_int = 5; break;
    case '60歳~69歳': $age_int = 6; break;
    case '70歳以上': $age_int = 7; break;
}

try {
    // トランザクションを開始して、複数処理の安全性を確保
    $pdo->beginTransaction();

    // データベースにデータを挿入するSQL
    $sql = "INSERT INTO contact_info (name, age, gender, question, request, display_flag) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    // 値をバインド
    $stmt->bindValue(1, $name, PDO::PARAM_STR);
    $stmt->bindValue(2, $age_int, PDO::PARAM_INT); // ageは数値
    $stmt->bindValue(3, $gender, PDO::PARAM_INT); // genderは数値
    $stmt->bindValue(4, $question, PDO::PARAM_STR);
    $stmt->bindValue(5, $request, PDO::PARAM_STR);
    $stmt->bindValue(6, $display_flag, PDO::PARAM_INT); // display_flagは数値

    // SQLを実行
    $stmt->execute();
    
    // 正常終了したらコミット
    $pdo->commit();

    // 二重送信を防ぐためにセッションデータをクリア
    unset($_SESSION['form_data']);

} catch (PDOException $e) {
    // エラーが発生したらロールバック
    $pdo->rollBack();
    echo "エラー: " . h($e->getMessage());
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ‐完了</title>
  <link rel="stylesheet" href="submit.css">
</head>

<body>
  <div>
    <h2 class="sub_title2">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
  </div>
</body>

</html>
