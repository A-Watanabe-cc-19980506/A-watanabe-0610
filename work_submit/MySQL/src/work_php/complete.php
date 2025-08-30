<?php
//外部ファイルの読み込み
require_once "functions.php";
require_once "const.php";
require_once "dbconnection.php";
require_once "inquiry_crud.php";

//セッションの開始
session_start();

//POSTリクエストの場合
//DB処理と自分自身へリダイレクトを行う
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  //トークンが正常な場合のみDB処理に進む
  $isSuccess = false;

  if (isValidToken($_POST["token"] ?? null, $_SESSION["csrftoken"])) {
    //DB接続
    $pdo = dbConnection();

    if ($pdo) {
      //DB接続が成功した場合のみINSERT
      //セッションから検証済みデータを取得
      $insertData = $_SESSION["validatedData"];

      //DB登録前に公開フラグをboolean型に変換する
      $insertData["display_flg"] = ($insertData["display_flg"] ?? null) === "1" ? true : false;

      $isSuccess = insertInquiryInfo($pdo, $insertData);
      $pdo = null;
    } else {
      $isSuccess = false;
    }
  }

  //DB処理の成功/失敗に応じてステータスをセット
  $_SESSION["status"] = $isSuccess ? "success" : "error";

  //使用済みのセッションデータを破棄
  unset($_SESSION["validatedData"], $_SESSION["csrftoken"]);

  //自分自身にリダイレクト
  header("Location: complete.php");
  exit;
}

//GETリクエストの場合
//セッションからステータスを取得
$status = $_SESSION["status"] ?? null;

//ステータスがエラーの場合のみ、セッションを消す
if ($status === "error") {
  unset($_SESSION["status"]);
}

//DB登録成功後のリロードでなければ入力画面に戻す
//成功ステータスが残っている場合はリダイレクトしない
if ($status === null) {
  header("Location: index.php");
  exit;
}
?>

<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-完了</title>
  <link rel="stylesheet" href="../CSS/work_php.css">
</head>

<body>
  <?php if ($_SESSION["status"] === "success") : ?>
    <div class="page_complete">
      <h2 class="content_title">お問い合わせいただき、誠にありがとうございました。</h2>
    </div>
    <a href="index.php">トップへ戻る</a>
  <?php else : ?>
    <div class="messagecontainer">
      <p class="message_text"><?= ERROR_PAGE_EXPIRED ?></p>
      <a href="index.php">トップへ戻る</a>
    </div>
  <?php endif; ?>
</body>

</html>