<?php
// post形式でない場合は入力画面にリダイレクト
session_start();
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ./work.php');
    exit();
}



// セッションがある場合にデータベースにデータを登録
if ($_SESSION) {
    // 作成したDB接続用のファイルを読み込んで使用する
    require 'database.php';

    // レコードの新規登録
    // 登録するデータを用意
    $name = $_SESSION['name'];
    $age = (int)$_SESSION['age'];
    $gender = ($_SESSION['gender'] === '男性') ? 1 : 2;
    $contact = $_SESSION['contact'];
    $open = isset($_SESSION['open']) ? $_SESSION['open'] : 0;
    $request = $_SESSION['request'];

    // ステートメントの準備　レコード新規追加
    $stmt = $pdo->prepare("INSERT INTO contact_info (
	name, age, gender,question,display_flg,request
    ) VALUES (
	:name, :age, :gender,:question,:display_flg,:request
    )");

    // 登録するデータをセット（パラメーターのバインド）
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindParam(':question', $contact, PDO::PARAM_STR);
    $stmt->bindParam(':display_flg', $open, PDO::PARAM_INT);
    $stmt->bindParam(':request', $request, PDO::PARAM_STR);

    // ステートメント実行
    try {
        $res = $stmt->execute();
        session_destroy();
    } catch (PDOException $e) {
        echo "エラー: " . $e->getMessage(); // エラーが発生した場合はメッセージを表示
        exit; // エラー時は処理を終了
    }
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <link rel="stylesheet" href="./finish.css">
    <title>完了画面</title>
</head>

<body>
    <main>
        <h1 class="responce">お問い合わせいただき、誠にありがとうございました。</h1>
        <h2 class="back">
            <a href="./work.php">トップへ戻る</a>
        </h2>
    </main>
</body>

</html>