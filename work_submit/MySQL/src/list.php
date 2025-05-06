<?php
include_once("const.php");
require_once("connect.php");

$sql = "SELECT id, age, gender, question FROM contact_info WHERE display_flg = {$display_flg_on}";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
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