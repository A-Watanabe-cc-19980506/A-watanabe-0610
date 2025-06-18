<!-- 登録情報確認 confirm-->
<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_form">
      <p class="register_confirm_p">以下の内容で登録します。お間違いないですか？</p>
      <div>
        <div class="separate_name">
            <div class="separate_name_small">
              <div class="name_95">
                <label class="register_label">セイ</label>
                <p class="register_value">{{ $data['kana_lastname'] }}</p>
              </div>
              </div>
              <div class="name_5"></div>
            </div>
            <div class="separate_name_small">
              <div class="name_5"></div>
              <div class="name_95">
                <label class="register_label">メイ</label>
                <p class="register_value">{{ $data['kana_name'] }}</p>
              </div>
            </div>
          </div>
          <div class="separate_name">
            <div class="separate_name_small">
              <div class="name_95">
                <label class="register_label">姓</label>
                <p class="register_value">{{ $data['lastname'] }}</p>
              </div>
              <div class="name_5"></div>
            </div>
            <div class="separate_name_small">
              <div class="name_5"></div>
              <div class="name_95">
                <label class="register_label">名</label>
                <p class="register_value">{{ $data['name'] }}</p>
              </div>
            </div>
          </div>
          <label class="register_label">メールアドレス</label>
          <input class="register_input register_input_large" id="register_email" type="text" name="register_email" required>
          <form method="post" action="">
      <input class="register_form_button button_1" type="submit" value="登録">
</form>
      <div class="return_form_button button_2">
        <a href="">戻る</a>
      </div>
    </div>
  </body>
</html>