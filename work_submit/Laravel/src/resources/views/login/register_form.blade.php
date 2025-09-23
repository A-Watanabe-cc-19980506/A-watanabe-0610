
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{asset('/css/login/register_form.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">会員登録</p>
        <form method="post" action="{{ route('confirm')}}">
          @csrf
          <div class="input_row">
            <div class="input_part">
              <label class="input_label" for="last_name_kana">セイ</label>
                <input class="text_area" type="text" name="last_name_kana" id="last_name_kana" value="{{ old('last_name_kana') }}" required maxlength="30">
                @error('last_name_kana')
                  <div class="error_message">{{ $message }}</div>
                @enderror
            </div>
            <div class="input_part">
              <label class="input_label" for="first_name_kana">メイ</label>
                <input class="text_area" type="text" name="first_name_kana" id="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength="30">
                @error('first_name_kana')
                  <div class="error_message">{{ $message }}</div>
                @enderror
            </div>
          </div>
          <div class="input_row">
            <div class="input_part">
              <label class="input_label" for="last_name_kanji">姓</label>
                <input class="text_area" type="text" name="last_name_kanji" id="last_name_kanji" value="{{ old('last_name_kanji') }}" required maxlength="30">
                @error('last_name_kanji')
                  <div class="error_message">{{ $message }}</div>
                @enderror
            </div>
            <div class="input_part">
              <label class="input_label" for="first_name_kanji">名</label>
                <input class="text_area" type="text" name="first_name_kanji" id="first_name_kanji" value="{{ old('first_name_kanji') }}" required maxlength="30">
                @error('first_name_kanji')
                  <div class="error_message">{{ $message }}</div>
                @enderror
            </div>
          </div>
          <label class="input_label" for="email">メールアドレス</label>
          <br>
          <input class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required>
          @error('email')
            <div class="error_message">{{ $message }}</div>
          @enderror
          <br>
          <label class="input_label" for="password">パスワード</label>
          @error('password')
            <div class="error_message">{{ $message }}</div>
          @enderror
          <br>
          <input class="text_input" id="password" type="password" name="password" required minlength="7" maxlength="50">
          <br>
          <input class="submit_btn" type="submit" value="送信">
        </form>
    </div> 
      <script src="{{asset('/js/confirm_form.js')}}"></script>
</body>
</html>