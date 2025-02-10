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

// データ取得クエリの実行（降順にする）
try {
    $stmt = $pdo->query("SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY created_at DESC"); // IDの降順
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

    <table class="formlist_table">
        <?php 
    $index = count($contacts); // データの総数を取得（降順のため）
    ?>
        <?php foreach ($contacts as $contact): ?>

            <tr class="formlist_tr">
                <td>No.<?= $index ?></td>
            <tr></tr>
            <th class="font_change formlist_th">年齢</th>
            <td class="formlist_td"><?= htmlspecialchars($contact['age']) ?></td>

            <th class="font_change formlist_th">性別</th>
            <td class="formlist_td"><?= $contact['gender'] == 1 ? '男性' : '女性' ?></td>

            <th class="font_change formlist_th">質問</th>
            <td class="question_text"><?= htmlspecialchars($contact['request']) ?></td>
            </tr>

             <?php $index--;
            ?>
        <?php endforeach; ?>
    </table>

    <a href="/contactform/contact.php" class="back_to_main">メインページに戻る</a>

</body>

</html>