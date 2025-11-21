<?php
session_start();
// POST以外のアクセス、またはCSRFトークンが無ければ処理を停止
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('不正なアクセスです');
}

// 📌 修正点 11: セッションからバリデーション済みデータを取得
if (!isset($_SESSION['validated_form'])) {
    // データがない場合はエラー処理またはフォーム入力画面へリダイレクト
    die('フォームデータが見つかりません');
}
$data_to_save = $_SESSION['validated_form'];
// 取得したデータを利用してメール送信やデータベース保存などの処理を行う
$name    = $data_to_save['name'];
$age     = $data_to_save['age'];
$gender  = $data_to_save['gender'];
$content = $data_to_save['content'];
// ... 処理 ...
// 📌 修正点 12: 処理が終わったらセッションデータをクリアする（二重送信防止）
unset($_SESSION['validated_form']);
unset($_SESSION['csrf_token']);
unset($_SESSION['form']); // 入力画面に戻るためのデータもクリア
?>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>お問い合わせ-完了</title>
    <link rel="stylesheet"href="work.css">
  </head>
  <body>
    <h2 class="sub-title">
      お問い合わせいただき、誠にありがとうございました。
    </h2>
    <p class="back-top">
      <a href="work.php">トップへ戻る</a>
    </p>
  </body>
</html>