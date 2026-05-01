<?php
// データベース接続情報
$host     = 'db';   // DBホスト名
$dbname  = 'database'; // データベース名
$user = 'user'; // ユーザー名
$password = 'password'; // パスワード
$charset  = 'utf8mb4';

// DSN（Data Source Name）
$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

try {
    // PDOインスタンス生成
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // エラーを例外で投げる
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // デフォルトのフェッチモード
        PDO::ATTR_EMULATE_PREPARES   => false,                  // エミュレートを無効化
    ]);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 公開フラグが立っているレコードのみ取得
    $sql = "SELECT id, age, gender, question, display_flg
            FROM contact_info
            WHERE display_flg = 1 
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $inquiries = $stmt->fetchAll();
    echo "データベースに接続できました。";
} catch (PDOException $e) {
    // 接続エラー時の処理
    exit('データベース接続失敗: ' . $e->getMessage());
}
//$id = trim($_POST['id'] ??'');
$name = trim($_POST['name'] ??'');
$age = (int) ($_POST['age'] ?? "");
$gender = (int) ($_POST['gender'] ?? "");
$question = trim($_POST['content'] ?? '');
$display_flg = (int) ($_POST['display_flg'] ?? "");
//$request = trim($_POST['request'] ??'');
$stmt = $pdo->prepare("INSERT INTO contact_info (name, age, gender, question, display_flg) VALUES (:name, :age, :gender, :question, :display_flg)");
$stmt->execute([':name' => $name, ':age' => $age, ':gender' => $gender, ':question' => $question, ':display_flg' => $display_flg]);
?>
