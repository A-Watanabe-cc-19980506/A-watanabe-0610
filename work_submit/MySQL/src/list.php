<?php
require_once 'db_connect.php';

try {
    $stmt = $pdo->prepare('SELECT id, name, age, gender, question, display_flg, request FROM contact_info WHERE display_flg = 1 ORDER BY id DESC');
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('データ取得エラー: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
}

$ageLabels = [
    1 => '20歳未満',
    2 => '20~29歳',
    3 => '30~39歳',
    4 => '40~49歳',
    5 => '50~59歳',
    6 => '60~69歳',
    7 => '70歳以上',
];
$genderLabels = [1 => '男性', 2 => '女性'];
?>
<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2>公開されたお問い合わせ一覧</h2>
    <table border="1" cellpadding="8" cellspacing="0">
      <thead>
        <tr>
          <th>番号</th>
          <th>お名前</th>
          <th>年齢</th>
          <th>性別</th>
          <th>お問い合わせ内容</th>
          <th>ご要望</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($contacts)): ?>
            <tr><td colspan="6">公開中のお問い合わせはありません。</td></tr>
            <?php else: ?>
            <?php  $totalContacts = count($contacts);  foreach ($contacts as $i => $row): ?>
              <tr>
                <td><?= $totalContacts - $i ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $ageLabels[$row['age']] ?? '未選択' ?></td>
                <td><?= $genderLabels[$row['gender']] ?? '未選択' ?></td>
                <td><?= nl2br(htmlspecialchars($row['question'])) ?></td>
                <td><?= nl2br(htmlspecialchars($row['request'])) ?></td>
              </tr>
            <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
    <div style="width: 150px; margin: 50px auto;">
      <a href="work.php">メインページに戻る</a>
    </div>
  </body>
</html>