<?php
function h($str)
{
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit;
}

$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$content = $_POST["content"];
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  <link rel="stylesheet" href="work.css">
  <script src="work.js">
    function goConfirm() {
      document.getElementById("contactForm").submit();
    }
  </script>
  <title>お問い合わせ-確認</title>
</head>

<body>
  <div class="inquiry">
    <form id="main_form" action="thanks.php" method="post">
      <!-- hiddenでデータを渡す -->
      <input type="hidden" name="name" value="<?= h($name) ?>">
      <input type="hidden" name="age" value="<?= h($age) ?>">
      <input type="hidden" name="gender" value="<?= h($gender) ?>">
      <input type="hidden" name="content" value="<?= h($content) ?>">
      <div class="form_contents">
        <!--名前-->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= h($name) ?></p>
          </div>
        </div>
        <!--年齢-->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">
            <p class=""><?= h($age) ?></p>
          </div>
        </div>
        <!--性別-->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <p class=""><?= h($gender) ?></p>
          </div>
        </div>
        <!--お問い合わせ-->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_content">
            <p class="long_text"><?= nl2br(h($content)) ?></p>
          </div>
        </div>
      </div>
      <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button_div">
        <input class="form_button" type="submit" value="送信">
        <input class="form_button" type="button" onclick="history.back()" value="戻る">
      </div>
    </form>
  </div>
</body>

</html>