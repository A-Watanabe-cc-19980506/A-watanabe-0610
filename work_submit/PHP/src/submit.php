<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: input.php");
    exit;
}

$name = htmlspecialchars($_POST["name"], ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST["email"], ENT_QUOTES, 'UTF-8');
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2 class="sub_title" style="margin-top:50px;">お問い合わせいただき、誠にありがとうございました。</h2>

          <a href="input.php">トップへ戻る</a>

      </div>
  </body>
</html>