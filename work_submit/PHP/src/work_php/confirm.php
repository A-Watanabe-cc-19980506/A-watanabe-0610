<?php
//外部ファイルの読み込み
require "array_data.php";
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

//フォームからのPOSTデータを取得
$postData = $_POST;

//バリデーション関数を実行し、結果を取得
$resultData = validatePostData($postData, $arrayAge);

//バリデーション結果をセッションに保存（エラーメッセージとバリデーションOKな値）
$_SESSION["errors"] = $resultData["errors"];
$_SESSION["validatedData"] = $resultData["validatedData"];

//バリデーション違反の場合お問い合わせフォームへリダイレクト
if (!empty($_SESSION["errors"])) {
  header("Location: index.php#inquiry_form_link");
  exit;
}

//画面表示用変数
$userName = $_SESSION["validatedData"]["name"] ?? "";
$ageValue = $arrayAge[$_SESSION["validatedData"]["age"]] ?? "";
$genderValue = (($_SESSION["validatedData"]["gender"] ?? "") === GENDER_CODE_MALE) ? "男性" : "女性";
$inquiryContent = $_SESSION["validatedData"]["content"] ?? "";

?>


<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>お問い合わせ-確認</title>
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
    <!-- 確認画面 -->
    <div class="inquiry_form">
      <form id="main_form" action="complete.php" method="POST">
        <input type="hidden" name="token" value="<?= escapeHtml($_SESSION["csrftoken"]); ?>">
        <div class="form_body">
          <!-- 名前 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">お名前</strong>
            </div>
            <div class="form_input_container">
              <p class="long_text"><?= escapeHtml($userName) ?></p>
            </div>
          </div>
          <!-- 年齢 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">ご年齢</strong>
            </div>
            <div class="form_input_container">
              <p class="long_text"><?= escapeHtml($ageValue) ?></p>
            </div>
          </div>
          <!-- 性別 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">性別</strong>
            </div>
            <div class="form_input_container">
              <p class="long_text"><?= escapeHtml($genderValue) ?></p>
            </div>
          </div>
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">お問い合わせ内容</strong>
            </div>
            <div class="form_input_container">
              <p class="long_text"><?= escapeHtml($inquiryContent) ?></p>
            </div>
          </div>
        </div>
        <p class="form_confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="form_button_container">
          <input class="form_button" type="submit" value="送信">
          <input class="form_button" type="button" onclick=history.back() value="戻る">
        </div>
      </form>
    </div>
  <?php endif; ?>
</body>

</html>