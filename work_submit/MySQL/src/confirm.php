<?php
include "constants.php";

// GETでアクセスの場合、入力画面へリダイレクト
if ($_SERVER["REQUEST_METHOD"] == "GET") {
  header("Location: work.php");
  exit;
}

session_start();
  
$name = $_SESSION["name"];
$age = $_SESSION["age"];
$gender = $_SESSION["gender"];
$content = $_SESSION["content"];
$request = $_SESSION["request"];
$display_flg = $_SESSION["display_flg"];

$age_display = $OPTIONS[$age];
$gender_display = $gender == "1" ? "男性": "女性"
?>

<html>
  <head>
    <title>お問い合わせ-確認</title>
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
              <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>" >
              <p class="form-display">
                <?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>
              </p>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-wrapper">
              <strong class="form-label">ご年齢</strong>
            </div>
            <div class="form-input-wrapper">
              <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, "UTF-8"); ?>" >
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
              <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender, ENT_QUOTES, "UTF-8"); ?>" >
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
              <input type="hidden" name="content" value="<?php echo htmlspecialchars($content, ENT_QUOTES, "UTF-8"); ?>" >
              <p class="form-display">
                <?php echo htmlspecialchars($content, ENT_QUOTES, "UTF-8");; ?>
              </p>
            </div>
          </div>
          <div class="form-group">
            <div class="form-label-wrapper">
              <strong class="form-label">ご要望</strong>
            </div>
            <div class="form-input-wrapper">
              <input type="hidden" name="request" value="<?php echo htmlspecialchars($content, ENT_QUOTES, "UTF-8"); ?>" >
              <p class="form-display">
                <?php echo htmlspecialchars($request, ENT_QUOTES, "UTF-8");; ?>
              </p>
            </div>
          </div>
          <?php if ($display_flg == "1"): ?>
            <p style="font-family: serif; text-align: center; color: red;">問い合わせを公開する</p>
          <?php else: ?>
              <p style="font-family: serif; text-align: center;">問い合わせを公開しない</p>
          <?php endif; ?>
          <input type="hidden" name="display_flg" value="<?php echo htmlspecialchars($display_flg, ENT_QUOTES, "UTF-8"); ?>">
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