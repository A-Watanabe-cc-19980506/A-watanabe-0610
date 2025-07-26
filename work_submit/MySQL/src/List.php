<?php
require_once 'pdo_connect.php';

$sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $pdo->query($sql);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ageLabels = [
  '1' => '20歳未満',
  '2' => '20~29歳',
  '3' => '30~39歳',
  '4' => '40~49歳',
  '5' => '50~59歳',
  '6' => '60~69歳',
  '7' => '70歳以上'
];
?>

<html>
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="work.css">
</head>
<body>
  <?php if (count($results) > 0): ?>
    <?php $no = count($results); ?>
    <?php foreach ($results as $row): ?>
      <p>No.<?= $no-- ?></p>
      <div class="inquiry_row">
        <div class="form_row small_column">
          <div class="form_item2">
            <strong class="form_item_text">年齢</strong>
          </div>
          <div class="form_content2 small_form_content">
            <p><?= htmlspecialchars($ageLabels[$row['age']] ?? '未設定', ENT_QUOTES, 'UTF-8') ?>&nbsp;</p>
          </div>
        </div>

        <div class="form_row small_column">
          <div class="form_item2">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content2 small_form_content">
            <p><?= ($row['gender'] == 1) ? '男性' : (($row['gender'] == 2) ? '女性' : '未設定') ?></p>
          </div>
        </div>

        <div class="form_row large_column">
          <div class="form_item2">
            <strong class="form_item_text">質問</strong>
          </div>
          <div class="form_content2">
            <p class="long_text"><?= nl2br(htmlspecialchars($row['question'])) ?></p>
          </div>
        </div>
      </div>
      <br>
    <?php endforeach; ?>
  <?php else: ?>
    <p>お問い合わせはまだありません。</p>
  <?php endif; ?>

  <div class="back_link">
    <a href="input.php">メインページに戻る</a>
  </div>
</body>
</html>