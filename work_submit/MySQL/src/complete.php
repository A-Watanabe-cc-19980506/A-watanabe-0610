<?php
include "db.php";

session_start();

// POST以外のアクセスは入力画面にリダイレクトする
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: work.php");
    exit;
}

$name = $_SESSION["name"];
$age = $_SESSION["age"];
$gender = $_SESSION["gender"];
$content = $_SESSION["content"];
$display_flg = $_SESSION["display_flg"];
$request = $_SESSION["request"];

if(isset($_SESSION["name"], $_SESSION["age"], $_SESSION["gender"], $_SESSION["content"], $_SESSION["display_flg"])) {
  $result = createContact($pdo, $name, $age, $gender, $content, $display_flg, $request);
}

if ($result) {
  error_log("success to createContact");
  unset($_SESSION["name"], $_SESSION["age"], $_SESSION["gender"], $_SESSION["content"], $_SESSION["display_flg"], $_SESSION["request"]);
} else {
  error_log("failed to createContact");
}
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="complete.css" />
    <meta
      name="viewport"
      content="width=device-width,initial-scale=1.0,minimum-scale=1.0"
    />
  </head>
  <body>
    <h2 class="complete-title" style="margin-top: 50px">お問い合わせいただき、誠にありがとうございました。</h2>
    <a href="work.php">トップへ戻る</a>
  </body>
</html>
