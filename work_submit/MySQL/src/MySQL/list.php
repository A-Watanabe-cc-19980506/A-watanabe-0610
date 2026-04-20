<?php
require 'connect.php';
$sql = "SELECT * FROM contact_info
        WHERE display_flg = 1
        ORDER BY id DESC";
$stmt = $pdo->query($sql);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ages = [
    '1' =>"20歳未満",
    '2' =>"20~29歳",
    '3' =>"30~39歳",
    '4' =>"40~49歳",
    '5' =>"50~59歳",
    '6' =>"60~69歳",
    '7' =>"70歳以上",
];
$genders = [
    '1' => '男性',
    '2' => '女性',
];
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="list.css">
        <title>お問い合わせ 一覧画面</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php foreach($contacts as $number => $contact):?>
        <p>No.<?php echo count($contacts) -$number ?></p>
        <table id="list" border='1'>
        <tr>
            <th>年齢</th>
            <td class="AG"><?php echo htmlspecialchars($ages[$contact['age']]); ?></td>
            <th>性別</th>
            <td class="AG"><?php echo htmlspecialchars($genders[$contact['gender']]); ?></td>
            <th>質問</th>
            <td class="QQ"><?php echo htmlspecialchars($contact['question']); ?></td>
        </tr>
        </table>
        <br>
        <?php endforeach; ?>
        <p><a href="work.php">メインページに戻る</a></p>
    </body>
</html>