<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
  </head>
  <body>
    <div class="form-container">
      <form class="login-form" action="{{ route('auth.login') }}" method="post">
        @csrf
        <p class="form__title">
          ログイン
        </p>
        @error('email')
            <div style="color: red";>{{ $message }}</div>
        @enderror
        <label class="form__label">メールアドレス</label>
        <input style="margin-bottom: 20px;" class="form__input" name="email" type="email" value="{{ old('email') }}" required>
        <label class="form__label">パスワード</label>
        <input class="form__input" name="password" type="password" required>
        <div class="form__actions">
          <button class="form__button--primary ">ログイン</button>
        </div>
      </form>
      <a class="form__signup-link" href="{{ route('auth.signup') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>