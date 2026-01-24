<?php
require_once 'db_connect.php';

$sql = "
SELECT * 
FROM contact_info 
WHERE display_flg = 1
ORDER BY id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$rows = $stmt->fetchAll();

$ages = [
  '1' => '20歳未満',
  '2' => '20〜29歳',
  '3' => '30〜39歳',
  '4' => '40〜49歳',
  '5' => '50〜59歳',
  '6' => '60〜69歳',
  '7' => '70歳以上',
];

$genders = [
  '1' => '男性',
  '2' => '女性',
];
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <title>お問い合わせ 一覧画面</title>
  <link rel="stylesheet" href="work.css">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <?php
    $no = count($rows);
    foreach ($rows as $row):
  ?>
  <p>No.<?php echo $no; ?></p>
  <div class="form_box">
  <div class="form_row_1">
    <div class="form_item">
      <strong class="form_item_text">ご年齢</strong>
    </div>
    <div class="form_content samll_form_content"><?php echo $ages[$row['age']]; ?></div>
  </div>
  <div class="form_row_1">
    <div class="form_item">
      <strong class="form_item_text">性別</strong>
    </div>
    <div class="form_content samll_form_content"><?php echo $genders[$row['gender']]; ?></div>
  </div>
  <div class="form_row_2">
    <div class="form_item_1">
      <strong class="form_item_text">質問</strong>
    </div>
    <div class="form_content_1">
      <p class="long_text">
      <?php echo nl2br(htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8')); ?>
      </p>
    </div>
  </div>
  </div>
  <?php
    $no--;
    endforeach;
  ?>
  <div class="back_main">
  <a href="mysql_top.php">メインページに戻る</a>
  </div>

</body>

</html>

