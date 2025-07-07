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
    <div class="contact-list">
      <h2>公開されたお問い合わせ一覧</h2>
      
      <?php if (empty($contacts)): ?>
        <p>公開中のお問い合わせはありません。</p>
      <?php else: ?>
        <?php $totalContacts = count($contacts); ?>
        <?php foreach ($contacts as $i => $row): ?>
          <div class="contact-item">
            <!-- 番号表示 -->
            <div class="contact-number">
              <?= $totalContacts - $i ?>
            </div>
            
            <!-- データ表示 -->
            <div class="contact-data">
              <!-- 年齢・性別セクション -->
              <div class="age-gender-section">
                <div class="age-gender-header">
                  <h4>年齢</h4>
                </div>
                <div class="age-gender-data">
                  <p><?= $ageLabels[$row['age']] ?? '未選択' ?></p>
                </div>
              </div>
              
              <div class="age-gender-section">
                <div class="age-gender-header">
                  <h4>性別</h4>
                </div>
                <div class="age-gender-data">
                  <p><?= $genderLabels[$row['gender']] ?? '未選択' ?></p>
                </div>
              </div>
              
              <!-- 質問セクション -->
              <div class="question-section">
                <div class="question-header">
                  <h4>質問</h4>
                </div>
                <div class="question-data">
                  <p><?= nl2br(htmlspecialchars($row['request'])) ?></p>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
      
      <div style="width: 150px; margin: 50px auto;">
        <a href="work.php">メインページに戻る</a>
      </div>
    </div>
  </body>
</html>