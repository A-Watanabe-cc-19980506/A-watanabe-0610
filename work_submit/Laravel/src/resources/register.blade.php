
<!-- 会員登録 register-->
<html>
  <head>
    <title>会員登録</title>
  <link rel="stylesheet" href="resources/register.css">
  </head>
  <body>
    <div id="register_form">
      <p class="register_title">会員登録</p>
        <form method="post" action="">
          <input type="hidden" name="register_form"value="register_value">
          <div class="separate_name">
            <div class="separate_name_small">
              <div class="name_95">
                <label class="register_label">セイ</label>
                <input class="register_input register_input_small" id="kana_lastname" type="text" name="kana_lastname" maxlength="30" required>
              </div>
              <div class="name_5"></div>
            </div>
            <div class="separate_name_small">
              <div class="name_5"></div>
              <div class="name_95">
                <label class="register_label">メイ</label>
                <input class="register_input register_input_small" id="kana_name" type="text" name="kana_name" maxlength="30" required>
              </div>
            </div>
          </div>
          <div class="separate_name">
            <div class="separate_name_small">
              <div class="name_95">
                <label class="register_label">姓</label>
                <input class="register_input register_input_small" id="lastname" type="text" name="lastname" maxlength="30" required>
              </div>
              <div class="name_5"></div>
            </div>
            <div class="separate_name_small">
              <div class="name_5"></div>
              <div class="name_95">
                <label class="register_label">名</label>
                <input class="register_input register_input_small" id="name" type="text" name="name" maxlength="30" required>
              </div>
            </div>
          </div>
          <label class="register_label">メールアドレス</label>
          <input class="register_input register_input_large" id="register_email" type="text" name="register_email" required>
          <label class="register_label">パスワード</label>
          <input class="register_input register_input_large" id="register_pas" type="text" name="register_pas" required>
          <input class="log_form_button" type="submit" value="送信">
        </form>
    </div>
  </body>
</html>

<!-- 登録情報確認 confirm-->
<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="resources/register.css">
  </head>
  <body>
    <div id="register_confirm">
      <p class="register_confirm_p">以下の内容で登録します。お間違いないですか？</p>
      <div>
            <label class="register_label">セイ</label>
            <input class="register_input" id="kana_lastname" type="text" name="kana_lastname" maxlength="30" required>
          </div>
          <div>
            <label class="register_label">メイ</label>
            <input class="register_input" id="kana_name" type="text" name="kana_name" maxlength="30" required>
          </div>
          <div>
            <label class="register_label">姓</label>
            <input class="register_input" id="lastname" type="text" name="lastname" maxlength="30" required>
          </div>
          <div>
            <label class="register_label">名</label>
            <input class="register_input" id="name" type="text" name="name" maxlength="30" required>
          </div>
          <div>
            <label class="register_label">メールアドレス</label>
            <input class="register_input" id="register_email" type="text" name="register_email" required>
          </div>
          <input class="register_form_button button_1" type="submit" value="登録">
          <input class="return_form_button button_2" type="submit" value="戻る">
    </div>
  </body>
</html>

<!-- 完了画面 complete -->
<html>
  <head>
    <title></title>
     <link rel="stylesheet" href="resources/register.css">
  </head>
  <body>
    <div class="complete_body">
      <p class="complete_user">ユーザー登録が完了しました。</p>
      <input class="complete_btn btn_1" type="submit" value="トップへ戻る">
      <input class="complete_btn btn_2" type="submit" value="ログイン">
    </div>
    
  </body>
</html>