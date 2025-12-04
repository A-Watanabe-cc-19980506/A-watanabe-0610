<?php
session_start();

// confirm.phpからのPOST以外で直接アクセスされたらフォームに戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php#inquiry_link');
    exit;
}

unset($_SESSION['csrf_token']);
unset($_SESSION['flash']);
unset($_SESSION['original']);
?>

<html>
  <head>
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <h2 class="sub_title" style="margin-top: 50px;">お問い合わせいただき、誠にありがとうございました。</h2>

          <a href="form.php#inquiry_link">トップへ戻る</a>

      </div>
  </body>
</html>