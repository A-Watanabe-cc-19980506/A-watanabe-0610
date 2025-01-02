<?php
include "constants.php";

session_start();
  
$name = $_SESSION["name"];
$age = $_SESSION["age"];
$gender = $_SESSION["gender"];
$content = $_SESSION["content"];

$age_display = $OPTIONS[$age];
$gender_display = $gender == "1" ? "男性": "女性"
?>

<html>
  <head>
    <title>お問い合わせ-確認work</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="confirm.css" />
    <meta
      name="viewport"
      content="width=device-width,initial-scale=1.0,minimum-scale=1.0"
    />
  </head>
  <body>
    <div class="inquiry">
    <form action="complete.php" method="post">
        <div class="form-container">
          <div class="form-group">
            <div class="form-label-wrapper">
              <strong class="form-label">お名前</strong>
            </div>
            <div class="form-input-wrapper">
              <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" >
              <p class="form-display">
                <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
              </p>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-wrapper">
              <strong class="form-label">ご年齢</strong>
            </div>
            <div class="form-input-wrapper">
              <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>" >
              <p class="form-display">
                <?php echo $age_display; ?>
              </p>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-wrapper">
              <strong class="form-label">性別</strong>
            </div>
            <div class="form-input-wrapper">
              <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?>" >
              <p class="form-display">
                <?php echo $gender_display; ?>
              </p>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-wrapper">
              <strong class="form-label">お問い合わせ内容</strong>
            </div>
            <div class="form-input-wrapper">
              <input type="hidden" name="content" value="<?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?>" >
              <p class="form-display">
                <?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8');; ?>
              </p>
            </div>
          </div>
        </div>
        <p class="confirm-form">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="form-button-wrapper">
          <input class="form-button" type="submit" value="送信">
          <input class="form-button" type="button" onclick="history.back()" value="戻る">
        </div>
      </form>
    </div>
    <!-- スクリプト -->
    <!-- <script src="work.js"></script> -->
  </body>
</html>
