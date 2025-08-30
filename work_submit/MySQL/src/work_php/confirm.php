<?php
//外部ファイルの読み込み
require_once "age.php";
require_once "functions.php";
require_once "const.php";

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

//バリデーション関数を実行し、エラー配列を受け取る
$errors = validatePostData($postData, $arrayAge);

//エラーがあったかどうかで処理を分岐
if (!empty($errors)) {
  //エラーの場合
  //エラーメッセージをセッションに保存
  $_SESSION["errors"] = $errors;

  //お問い合わせフォームへリダイレクト
  header("Location: index.php#inquiry_form_link");
  exit;
} else {
  //正常な場合
  //古いセッションの情報が残っていればクリアする
  unset($_SESSION["errors"]);

  //公開フラグの値が1以外の場合は0へ変換する
  $postData["display_flg"] = ($postData["display_flg"] ?? "") === "1" ? "1" : "0";

  //バリデーション済みのPOSTデータを完了画面で使うためにセッションに保存
  $_SESSION["validatedData"] = $postData;

  //画面表示用変数を用意
  $userName = $postData["name"] ?? "";
  $ageValue = getAgeValue($arrayAge, $postData["age"]);
  $genderValue = getGenderValue($postData["gender"]);
  $inquiryContent = $postData["content"] ?? "";
  $requestContent = $postData["request"] ?? "";
  $display_flg = $postData["display_flg"];
}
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
    <div class="messagecontainer">
      <p class="message_text"><?= ERROR_PAGE_EXPIRED ?></p>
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
          <!-- お問い合わせ内容 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">お問い合わせ内容</strong>
            </div>
            <div class="form_input_container">
              <p class="long_text"><?= escapeHtml($inquiryContent) ?></p>
            </div>
          </div>
          <!-- ご要望 -->
          <div class="form_group last_form_group">
            <div class="form_label_container">
              <strong class="form_label">ご要望</strong>
            </div>
            <div class="form_input_container">
              <p class="long_text"><?= escapeHtml($requestContent) ?></p>
            </div>
          </div>
          <!-- 公開/非公開 -->
          <?php if ($display_flg === "1") {
            echo '<p class="display_confirmation_text display_public">問い合わせを公開する</p>';
          } else {
            echo '<p class="display_confirmation_text display_private">問い合わせを公開しない</p>';
          }
          ?>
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