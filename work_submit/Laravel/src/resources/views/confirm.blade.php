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
              <p class='register_input register_input_small confirm_p'>{{ $data['last_name_kana'] }}</p>
            </div>
            <div class="name_5"></div>
          </div>
          <div class="separate_name_small">
            <div class="name_5"></div>
            <div class="name_95">
              <label class="register_label">メイ</label>
              <p class='register_input register_input_small confirm_p'>{{ $data['first_name_kana'] }}</p>
            </div>
          </div>
        </div>
        <div class="separate_name">
          <div class="separate_name_small">
            <div class="name_95">
              <label class="register_label">姓</label>
              <p class='register_input register_input_small confirm_p'>{{ $data['last_name_kanji'] }}</p>
            </div>
            <div class="name_5"></div>
          </div>
          <div class="separate_name_small">
            <div class="name_5"></div>
            <div class="name_95">
              <label class="register_label">名</label>
              <p class='register_input register_input_small confirm_p'>{{ $data['first_name_kanji'] }}</p>
            </div>
          </div>
        </div>
        <label class="register_label">メールアドレス</label>
        <p class='register_input register_input_large confirm_p'>{{ $data['email'] }}</p>
        <button type="submit" class="register_form_button button_1">登録</button>
      </form>
    <button class="return_form_button button_2" type="button" onclick="history.back();">戻る</button>
  </div>
</body>

</html>