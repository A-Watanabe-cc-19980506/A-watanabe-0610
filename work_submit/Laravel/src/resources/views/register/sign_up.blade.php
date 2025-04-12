<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_wrap">
      <h2>会員登録</h2>
      <form action="{{ route('register.confirm') }}" method="POST">
      @csrf
      <div class="sign_up_kana_area">
          <label>
            <div class="sign_up_kana_last_name">セイ</div>
            <input type="text" name="last_name_kana" value="{{ old('last_name_kana') }}"  required maxlength='30' class="sign_up_kana_last_name_form">
            @error('last_name_kana')
              <div class="error-message">{{ $message }}</div>
            @enderror
          </label>
          <label>
            <div class="sign_up_kana_first_name">メイ</div>
            <input type="text" name="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength='30' class="sign_up_kana_first_name_form">
            @error('first_name_kana')
              <div class="error-message">{{ $message }}</div>
            @enderror
          </label>
        </div>
        <div class="sign_up_kanji_area">
          <label>
            <div class="sign_up_kanji_last_name">姓</div>
            <input type="text" name="last_name_kanji" value="{{ old('last_name_kanji') }}" required maxlength='30' class="sign_up_kanji_last_name_form">
            @error('last_name_kanji')
              <div class="error-message">{{ $message }}</div>
            @enderror
            </label>
          <label>
            <div class="sign_up_kanji_first_name">名</div>
            <input type="text" name="first_name_kanji" value="{{ old('first_name_kanji') }}" required maxlength='30' class="sign_up_kanji_first_name_form">
            @error('first_name_kanji')
              <div class="error-message">{{ $message }}</div>
            @enderror
          </label>
        </div>
        <label>
          <div class="sign_up_email">メールアドレス</div>
          <input type="email" name="email"  value="{{ old('email') }}" required class="sign_up_email_form">
          @error('email')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </label>
        <label>
          <div class="sign_up_password">パスワード</div>
          <input type="password" name="password" required minlength="7" maxlength="50" class="sign_up_password_form">
          @error('password')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </label>
        <input type="submit" class="register_btn">
      </div>
    </form>
  </body>
</html>