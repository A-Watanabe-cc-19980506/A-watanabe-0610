<?php
require 'db_connect.php';

/*
 * 公開フラグが1のデータのみ取得（新しい順）
 */
$sql = "
  SELECT
    age,
    gender,
    question
  FROM content_info
  WHERE display_flg = 1
  ORDER BY id DESC
";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>お問い合わせ 一覧画面</title>
<link rel="stylesheet" href="php_work.css">
<meta charset="UTF-8">
</head>
<body>

  <?php
    // Noを降順の連番で表示
    $no = count($rows);
  ?>
  <?php foreach ($rows as $row): ?>
    <p>No.<?= $no-- ?></p>

    <div style="display: flex; width: 100%;">

      <!-- 年齢 -->
      <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
        <div class="form_item">
          <strong class="form_item_text">年齢</strong>
        </div>
        <div class="form_content samll_form_content">
          <p><?= htmlspecialchars($row['age'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>

      <!-- 性別 -->
      <div class="form_row" style="border-bottom: solid silver 1px; width: 10%;">
        <div class="form_item">
          <strong class="form_item_text">性別</strong>
        </div>
        <div class="form_content samll_form_content">
          <p>
            <?= $row['gender'] == 1 ? '男性' : '女性' ?>
          </p>
        </div>
      </div>

      <!-- 質問 -->
      <div class="form_row" style="border-bottom: solid silver 1px; width: 80%;">
        <div class="form_item" style="width:2.4%;">
          <strong class="form_item_text">質問</strong>
        </div>
        <div class="form_content" style="width:100%;">
          <p class="long_text">
            <?= nl2br(htmlspecialchars($row['question'], ENT_QUOTES, 'UTF-8')) ?>
          </p>
        </div>
      </div>

    </div>
  <?php endforeach; ?>

<div style="width: 150px; margin: 50px auto;">
  <a href="php_work.php">メインページに戻る</a>
</div>

</body>
</html>
