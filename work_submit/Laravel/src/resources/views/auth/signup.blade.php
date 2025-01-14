<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
  </head>
  <body>
    <div class="form-container">
      <form class="signup-form" action="{{ route('auth.confirm') }}" method="post">
        @csrf
        <p class="form__title">
          会員登録
        </p>
        <div class="form__body">
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">セイ</label>
              <input class="form__input" name="last_name_kana" type="text" required maxlength="30" value="{{ old('last_name_kana') }}">
              @error('last_name_kana')
                  <div class="error-message">{{ $message }}</div>
              @enderror
            </div>
            <div class="form__input-item">
              <label class="form__label">メイ</label>
              <input class="form__input" name="first_name_kana" type="text" required maxlength="30" value="{{ old('first_name_kana') }}">
              @error('first_name_kana')
                  <div class="error-message">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">姓</label>
              <input class="form__input" name="last_name_kanji" type="text" required maxlength="30" value="{{ old('last_name_kanji') }}">
              @error('last_name_kanji')
                  <div class="error-message">{{ $message }}</div>
              @enderror
            </div>
            <div class="form__input-item">
            <label class="form__label">名</label>
              <input class="form__input" name="first_name_kanji" type="text" required maxlength="30" value="{{ old('first_name_kanji') }}">
              @error('first_name_kanji')
                  <div class="error-message">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">メールアドレス</label>
              <input class="form__input" name="email" type="email" name="email" required value="{{ old('email') }}">
              @error('email')
                  <div class="error-message">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">パスワード</label>
              <input class="form__input" name="password" type="password" required>
              @error('password')
                  <div class="error-message">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
        <div class="form__actions">
          <button type="submit" class="form__button--primary ">送信</button>
        </div>
      </form>
    </div>
  </body>
</html>