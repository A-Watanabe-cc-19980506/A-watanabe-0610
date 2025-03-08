<?php
require 'pdo.php';

$sql = "SELECT * FROM contact_info WHERE display_fig = 1 ORDER BY id DESC";
$stmt = $dbh->prepare($sql);
$stmt -> execute();
$rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

$age_num = [
  1 => "20歳未満",
  2 => "20~29歳",
  3 => "30~39歳",
  4 => "40~49歳",
  5 => "50~59歳",
  6 => "60歳以上",
]
?>

<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <div class="inquiry_body">
      <?php foreach ($rows as $row): ?>
        <?php echo "<p class='inquiry_no'>No." . $row['id'] . "</p>"; ?> 
        <div class="inquiry_block">
          <div class="inquiry_age_title">年齢</div>
          <div class="inquiry_age_content">
            <?php echo $age_num[$row['age']]; ?>
          </div>
          <div class="inquiry_gender_title">性別</div>
          <div class="inquiry_gender_content">
            <?php 
              if ($row['gender'] == 1){
                echo "男性";
              } else {
                echo "女性";
              } 
            ?>
          </div>
          <div class="inquiry_content_title">質問</div>
          <div class="inquiry_content_content">
            <?php echo $row['question'];?>
          </div>
        </div>
        <?php endforeach; ?>
      <a href="work.php" class="back-main">メインページに戻る</a>
    </div>
  </body>
</html>