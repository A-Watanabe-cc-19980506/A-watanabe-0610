
<?php

$host = 'mysql-db-1';  // MySQLコンテナの名前（ホスト名）
$dbname = 'database';  // 使用するデータベース名
$username = 'root';    // MySQLのユーザー名
$password = 'password'; // MySQLのパスワード

try {
    // PDOインスタンスを作成
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4;port=3306";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // エラーモードを例外に設定
    ]);
} catch (PDOException $e) {
    die("データベース接続エラー: " . $e->getMessage()); // 接続エラー時に停止
}

// データ取得クエリの実行
try {
    $stmt = $pdo->query("SELECT * FROM contact_info ORDER BY created_at DESC");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("データ取得エラー: " . $e->getMessage());
}

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>株式会社LWF</title>
</head>

<body>

<h2>お問い合わせ一覧</h2>

<table>
    <tr>
        <th>ID</th>
        <th>名前</th>
        <th>年齢</th>
        <th>性別</th>
        <th>質問</th>
        <th>表示フラグ</th>
        <th>リクエスト</th>
        <th>作成日時</th>
    </tr>
    <?php foreach ($contacts as $contact): ?>
    <tr>
        <td><?= htmlspecialchars($contact['id']) ?></td>
        <td><?= htmlspecialchars($contact['name']) ?></td>
        <td><?= htmlspecialchars($contact['age']) ?></td>
        <td><?= $contact['gender'] == 1 ? '男性' : '女性' ?></td>
        <td><?= htmlspecialchars($contact['question']) ?></td>
        <td><?= $contact['display_flg'] == 1 ? '表示' : '非表示' ?></td>
        <td><?= htmlspecialchars($contact['request']) ?></td>
        <td><?= htmlspecialchars($contact['created_at']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>