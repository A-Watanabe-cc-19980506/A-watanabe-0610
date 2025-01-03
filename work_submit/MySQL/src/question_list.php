<?php 
include "db.php";
include "constants.php";

$records = getContactList($pdo);

?>

<html>
  <head>
    <title>お問い合わせ一覧画面</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="question_list.css" />
    <meta
      name="viewport"
      content="width=device-width,initial-scale=1.0,minimum-scale=1.0"
    />
  </head>
  <body>
    <div class="inquiry-container">
      <?php foreach ($records as $index => $record): ?>
        <div class="inquiry-item">
          <p>No.<?php echo htmlspecialchars($index + 1, ENT_QUOTES, "UTF-8"); ?></p>
          <div class="inquiry-details">
            <div style="width: 10%;" class="inquiry-row">
              <div class="inquiry-key"><strong class="inquiry-key-text">年齢</strong></div>
              <div class="inquiry-value small-value">
                <p><?php echo $OPTIONS[$record["age"]]; ?></p></div>
            </div>
            <div style="width: 10%;" class="inquiry-row">
              <div class="inquiry-key"><strong class="inquiry-key-text">性別</strong></div>
              <div class="inquiry-value small-value"><p><?php echo $record["gender"] == "1" ? "男性": "女性"; ?></p></div>
            </div>
            <div style="width: 80%;" class="inquiry-row">
              <div style="width: 2.4%;" class="inquiry-key"><strong class="inquiry-key-text">質問</strong></div>
              <div style="width: 100%;" class="inquiry-value"><p><?php echo htmlspecialchars($record["question"], ENT_QUOTES, "UTF-8"); ?></p></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="width: 150px; margin: 50px auto;">
      <a href="work.php">メインページに戻る</a>
    </div>
  </body>
</html>
