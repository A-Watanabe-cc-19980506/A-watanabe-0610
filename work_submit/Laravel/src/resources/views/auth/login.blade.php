<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_wrap">
      <h2>ログイン</h2>
      @if ($errors->has('auth_error'))
        <p class="error-message">{{ $errors->first('auth_error') }}</p>
      @endif
      <form action="{{ route('auth.login') }}" method="POST">
        @csrf
        <label>
          <div class="sign_in_email">メールアドレス</div>
          <input type="text" name="email" value="{{ old('email') }}" required class="sign_in_email_form">
          @error('email')
            <p class="error-message">{{ $message }}</p>
          @enderror
        </label>
        <label>
          <div class="sign_in_password">パスワード</div>
          <input type="password" name="password" required class="sign_in_password_form">
          @error('password')
            <p class="error-message">{{ $message }}</p>
          @enderror
        </label>
        <button class="sign_in_btn">ログイン</button>
      </form>
      <a href="{{ route('register.sign_up') }}" class="jump_sign_up">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>
