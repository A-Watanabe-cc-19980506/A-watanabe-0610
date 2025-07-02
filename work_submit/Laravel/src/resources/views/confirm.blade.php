<!-- 登録情報確認 confirm-->
<html>

<head>
  <title>登録情報確認</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>
  <div class="register_form">
    <form method="POST" action="{{ route('complete') }}">
      @csrf
      <p class="register_confirm_p">以下の内容で登録します。お間違いないですか？</p>
      <div>
        <div class="separate_name">
          <div class="separate_name_small">
            <div class="name_95">
              <label class="register_label">セイ</label>
              <input class='register_input register_input_small' type="text" name="last_name_kana"
                value="{{ $data['last_name_kana'] }}" readonly>
            </div>
            <div class="name_5"></div>
          </div>
          <div class="separate_name_small">
            <div class="name_5"></div>
            <div class="name_95">
              <label class="register_label">メイ</label>
              <input class='register_input register_input_small' type="text" name="first_name_kana"
                value="{{ $data['first_name_kana'] }}" readonly>
            </div>
          </div>
        </div>
        <div class="separate_name">
          <div class="separate_name_small">
            <div class="name_95">
              <label class="register_label">姓</label>
              <input class='register_input register_input_small' type="text" name="last_name_kanji"
                value="{{ $data['last_name_kanji'] }}" readonly>
            </div>
            <div class="name_5"></div>
          </div>
          <div class="separate_name_small">
            <div class="name_5"></div>
            <div class="name_95">
              <label class="register_label">名</label>
              <input class='register_input register_input_small' type="text" name="first_name_kanji"
                value="{{ $data['first_name_kanji'] }}" readonly>
            </div>
          </div>
        </div>
        <label class="register_label">メールアドレス</label>
        <input class='register_input register_input_large' type="text" name="'email" value="{{ $data['email'] }}"
          readonly>
        <input type="hidden" name="password" value="{{ $data['password'] }}">
        <input class="register_form_button button_1" type="submit" value="登録">
    </form>
    <button class="return_form_button button_2" type="button" onclick="history.back();">戻る</button>
  </div>
</body>

</html>