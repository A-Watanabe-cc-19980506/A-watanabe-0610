<?php
//外部ファイルの読み込み
require "functions.php";
require "const.php";

//セッションの開始
session_start();

//POSTリクエスト以外は入力画面にリダイレクトさせる
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit;
}

//トークンチェック関数を実行
$isDisplayErrorMessage = false;
if (!isValidToken($_POST["token"] ?? null, $_SESSION["csrftoken"])) {
  $isDisplayErrorMessage = true;
}

//ワンタイムトークンを破棄
unset($_SESSION["csrftoken"]);

?>

<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="../CSS/work_php.css">
</head>

<body>
  <?php if ($isDisplayErrorMessage) : ?>
    <!-- トークン認証エラーの場合は、エラーメッセージを表示 -->
    <div class="errorcontainer">
      <p class="errorMsg_page_expired"><?= ERROR_PAGE_EXPIRED ?></p>
      <a href="index.php">トップへ戻る</a>
    </div>
  <?php else : ?>
    <div class="page_complete">
      <h2 class="content_title">お問い合わせいただき、誠にありがとうございました。</h2>
    </div>
    <a href="index.php">トップへ戻る</a>
  <?php endif; ?>

</body>

</html>