<?php
//外部ファイルの読み込み
require_once "dbconnection.php";
require_once "inquiry_crud.php";
require_once "age.php";
require_once "functions.php";
require_once "const.php";

//DB接続
$pdo = dbConnection();

if ($pdo) {
  //DB接続が成功した場合のみINSERT処理を実行
  $inquiries = selectInquiryInfo($pdo);
  $pdo = null;

  if (count($inquiries) === 0) {
    // 取得データ0件の場合のメッセージ設定
    $infoMsg = INFO_NO_INQUIRIES;
    $inquiries = [];
  } elseif ($inquiries === false) {
    // SELECT処理失敗時のエラーメッセージ設定
    $errorMsg = ERROR_FETCH_INQUIRIES;
    $inquiries = [];
  }
} else {
  //DB接続失敗時のエラーメッセージ設定
  $errorMsg = ERROR_ESTABLISHING_DATABASE_CONNECTION;
  $inquiries = [];
}
?>

<html>

<head>
  <title>お問い合わせ 一覧画面</title>
  <link rel="stylesheet" href="../CSS/work_php.css">
</head>

<body>
  <?php if (!empty($errorMsg)): //エラーがある場合の画面表示 ?>
    <div class="messagecontainer">
      <p class="message_text"><?= $errorMsg ?></p>
      <a href="index.php">トップへ戻る</a>
    </div>

  <?php elseif (!empty($infoMsg)): //取得データ0件の場合の画面表示 ?>
    <div class="messagecontainer">
      <p class="message_text"><?= $infoMsg ?></p>
      <a href="index.php">トップへ戻る</a>
    </div>

  <?php else: //上記以外（通常表示） ?>
    <?php
    $total = count($inquiries);
    foreach ($inquiries as $index => $inquiry) {
      //降順で表示
      $no = $total - $index;
    ?>
      <p>No.<?= $no ?></p>
      <div class="form_inquiry">
        <!-- 年齢 -->
        <div class="form_group form_inquiry_cell">
          <div class="form_label_container">
            <strong class="form_label">年齢</strong>
          </div>
          <div class="form_input_container samll_form_input_container">
            <p><?= getAgeValue($arrayAge, $inquiry["age"]) ?></p>
          </div>
        </div>
        <!-- 性別 -->
        <div class="form_group form_inquiry_cell">
          <div class="form_label_container">
            <strong class="form_label">性別</strong>
          </div>
          <div class="form_input_container samll_form_input_container">
            <p><?= getGenderValue($inquiry["gender"]) ?></p>
          </div>
        </div>
        <!-- 質問 -->
        <div class="form_group form_inquiry_cell_question">
          <div class="form_label_container label_narrow">
            <strong class="form_label">質問</strong>
          </div>
          <div class="form_input_container container_full">
            <p class="long_text"><?= escapeHtml($inquiry["question"]) ?></p>
          </div>
        </div>
      </div>
    <?php } ?>
  <?php endif; ?>
  <div class="back_link_container">
    <a href="index.php">メインページに戻る</a>
  </div>
</body>

</html>