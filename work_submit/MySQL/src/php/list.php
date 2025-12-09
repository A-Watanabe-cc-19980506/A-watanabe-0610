<?php
require 'db_connect.php';

// 公開フラグ display_flg = 1 のものだけ取得（新しい順）
$sql = "SELECT * FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
$stmt = $pdo->query($sql);
$results = $stmt->fetchAll();

$ages = [
  1 => "20歳未満",
  2 => "20〜29歳",
  3 => "30〜39歳",
  4 => "40〜49歳",
  5 => "50〜59歳",
  6 => "60〜69歳",
  7 => "70歳以上",
];

$gender_list = [
  1 => "男性",
  2 => "女性",
];
?>
<!DOCTYPE html>
<html>
  <head>
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="https://work.code-strategy.app/CSS/work_php.css">
  </head>
  <body>

<?php if (empty($results)): ?>

    <p>公開されているお問い合わせはありません。</p>

<?php else: ?>

  

    <?php $total = count($results); foreach ($results as $index => $row): ?>

    <p>No.<?= $total - $index ?></p>

       

        <div style="display: flex; width: 100%;">

          <!-- 年齢 -->
          <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
            <div class="form_item">
              <strong class="form_item_text">年齢</strong>
            </div>
            <div class="form_content samll_form_content">
              <p><?= htmlspecialchars($ages[$row['age']], ENT_QUOTES) ?></p>
            </div>
          </div>

          <!-- 性別 -->
          <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
            <div class="form_item">
              <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content samll_form_content">
              <p><?= htmlspecialchars($gender_list[$row['gender']], ENT_QUOTES) ?></p>
            </div>
          </div>

          <!-- 質問 -->
          <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
            <div class="form_item" style="width:2.4%;">
              <strong class="form_item_text">質問</strong>
            </div>
            <div class="form_content" style="width:100%;">
              <p class="long_text"><?= nl2br(htmlspecialchars($row['question'], ENT_QUOTES)) ?></p>
            </div>
          </div>

        </div>

    <?php endforeach; ?>

<?php endif; ?>


    <div style="width: 150px; margin: 50px auto;">  
      <a href="index.php">メインページに戻る</a>
    </div>

  </body>
</html>
