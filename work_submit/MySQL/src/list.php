<?php
include_once("const.php");
require_once("connect.php");

$sql = "SELECT * FROM contact_info";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// // DB取得結果のダミー
// $data = [
//     [
//         'id' => 1,
//         'age' => 1, // 20~29歳
//         'gender' => 1, // 男性
//         'question' => 'PHPの使い方を教えてください。'
//     ],
//     [
//         'id' => 2,
//         'age' => 2, // 30~39歳
//         'gender' => 2, // 女性
//         'question' => 'MySQLとの連携がうまくいきません。'
//     ],
//     [
//         'id' => 3,
//         'age' => 0, // 20歳未満
//         'gender' => 1, // 男性
//         'question' => 'HTMLとCSSの勉強方法を教えてほしいです。'
//     ]
// ];

?>

<html>
    <head>
    <meta charset="utf-8">
        <title>お問い合わせ 一覧画面</title>
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <table class="inquiry_list">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>年齢</th>
                    <th>性別</th>
                    <th>質問</th>
                </tr>
            </thead>
            <tbody>
            
                <?php foreach ($results as $entry): ?>
            <tr>
                <td><?= htmlspecialchars($entry['id']) ?></td>
                <td><?= htmlspecialchars($ages[$entry['age']]) ?></td>
                <td><?= htmlspecialchars($genders[$entry['gender']]) ?></td>
                <td><?= nl2br(htmlspecialchars($entry['question'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php" class="back_button">メインページに戻る</a>
    </div>
    </body>
</html>