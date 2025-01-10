<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
  </head>
  <body>
    <div class="form-container">
      <form class="confirm-form" action="{{ route('auth.handleConfirmForm') }}" method="post">
        @csrf
        <p class="form__title">
        以下の内容で登録します。お間違いないですか？
        </p>
        <div class="form__body">
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">セイ</label>
              <input class="form__input" name="last_name_kana" type="text" required maxlength="30" value="{{ $data['last_name_kana'] }}" readonly>
            </div>
            <div class="form__input-item">
              <label class="form__label">メイ</label>
              <input class="form__input" name="first_name_kana" type="text" required maxlength="30" value="{{ $data['first_name_kana'] }}" readonly>
            </div>
          </div>
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">姓</label>
              <input class="form__input" name="last_name_kanji" type="text" required maxlength="30" value="{{ $data['last_name_kanji'] }}" readonly>
            </div>
            <div class="form__input-item">
            <label class="form__label">名</label>
              <input class="form__input" name="first_name_kanji" type="text" required maxlength="30" value="{{ $data['first_name_kanji'] }}" readonly>
            </div>
          </div>
          <div class="form__input-row">
            <div class="form__input-item">
              <label class="form__label">メールアドレス</label>
              <input class="form__input" name="email" type="email" name="email" required value="{{ $data['email'] }}" readonly>
            </div>
          </div>
        </div>
        <input type="hidden" name="password"  value="{{ $data['password'] }}">
        <div class="form__actions">
          <button type="submit" name="action" value="register" class="form__button--primary">登録</button>
          <button type="submit" name="action" value="return" class="form__button--secondary">戻る</button>
        </div>
      </form>
    </div>
  </body>
</html>