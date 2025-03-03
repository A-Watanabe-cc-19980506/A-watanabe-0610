<?php 
session_start();

//エラーメッセージと入力内容を削除
$_SESSION["flash"] = [];
$_SESSION["original"] = [];

//POST以外でアクセスされたときにお問い合わせ内容入力画面にリダイレクト
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: work.php');
    exit();
}

//データベース接続用ファイルをインポート
require 'db_connection.php';

//データベース接続＋データベースハンドルに代入
$dbh = db_connect();

//ユーザーが入力したPOST値
$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$question = $_POST["question"];
$display_flg = $_POST["display_flg"]; //1or2が入っている
$request = $_POST["request"];

// POSTされたトークンを取得
$token = isset($_POST["token"]) ? $_POST["token"] : "";

// セッション変数のトークンを取得（変数に代入）
$session_token = isset($_SESSION["token"]) ? $_SESSION["token"] : "";

// セッション変数のトークンを削除（セッション変数の値をnullにする）
unset($_SESSION["token"]);

// POSTされたトークンとセッション変数のトークンの比較
if ($token != "" && $token == $session_token) {
    // 登録画面送信データの登録を行う
    try {
        //SQLをプリペア（用意）＋パラメータをバインド（繋ぐ）
        $stmt = $dbh->prepare("INSERT INTO contact_info (name, age, gender, question, display_flg, request)
        VALUES (:name, :age, :gender, :question, :display_flg, :request)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':question', $question);
        $stmt->bindParam(':display_flg', $display_flg);
        $stmt->bindParam(':request', $request);

        //SQLを実行
        $stmt->execute();

        // echo "レコードが作成されました";
    } catch (PDOException $e) {
        // print('エラー:' . $e->getMessage());
        exit();
    }

    //データベース接続を切る
    $dbh = null;
} else {
    // echo "ERROR:不正な登録処理です";
}

?>

<html>

<head>
    <meta charset="utf-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="../CSS/complete.css">
</head>

<body>
    <h2 class="sub_title">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
</body>

</html>
