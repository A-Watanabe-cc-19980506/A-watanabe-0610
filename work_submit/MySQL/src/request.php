<?php
$age_data = [];
for ($i = 1; $i <= 7; $i++) {
    if ($i === 1) {
        $age_data[$i] = '20歳未満';
    } elseif ($i === 7) {
        $age_data[$i] = '70歳以上';
    } else {
        $age_data[$i] = (($i - 2) * 10 + 20) . '〜' . (($i - 1) * 10 + 19) . '歳';
    }
}

require_once 'dbc.php';

$sql = 'SELECT ROW_NUMBER() OVER(ORDER BY id ASC) AS number, age,gender,question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC;';
$stmt = $pdo->query($sql);
$inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

$age_list = [
  '1' => '20歳未満',
  '2' => '20~29歳',
  '3' => '30~39歳',
  '4' => '40~49歳',
  '5' => '50~59歳',
  '6' => '60~69歳',
  '7' => '70歳以上',
];

$gender_list = [
  '1' => '男性',
  '2' => '女性'
];
?>
<html>

<head>
  <title>お問い合わせ 一覧画面</title>
  <link rel="stylesheet" href="request.css">
</head>

<body>
  <?php foreach ($inquiries as $inquiry): ?>
    <p>No.<?php echo $inquiry['number']; ?></p>

    <!-- 年齢・性別・質問の横並び -->
    <div class="row_wrap">

      <!-- 年齢 -->
      <div class="form_row age_col">
        <div class="form_item">
          <strong class="form_item_text">年齢</strong>
        </div>
        <div class="form_content samll_form_content">
          <p><?php echo $age_data[$inquiry['age']] ?></p>
        </div>
      </div>

      <!-- 性別 -->
      <div class="form_row gender_col">
        <div class="form_item">
          <strong class="form_item_text">性別</strong>
        </div>
        <div class="form_content samll_form_content">
          <p><?php echo $gender_list[$inquiry['gender']] ?></p>
        </div>
      </div>

      <!-- 質問 -->
      <div class="form_row question_col">
        <div class="form_item question_label">
          <strong class="form_item_text">質問</strong>
        </div>
        <div class="form_content question_content">
          <p class="long_text"><?php echo $inquiry['question']; ?></p>
        </div>
      </div>

    </div>
  <?php endforeach; ?>

  <!-- 戻るリンク -->
  <div class="back_link">
    <a href="index.php">メインページに戻る</a>
  </div>
</body>