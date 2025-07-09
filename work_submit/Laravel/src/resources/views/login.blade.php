<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
  <body>
    <div id="login_body">
      <p class="title">ログイン</p>
      <form method="post" action="{{ route('login_go') }}">
        @csrf

        @if ($errors->any())
        <div>
          <!-- 最初の1つだけ表示 -->
          <p class="error_mes">{{ $errors->first('login') }}</p>
        </div>
        @endif

        <input type="hidden" name="login_form" value="login_value">
          <label class="label" for="email">メールアドレス</label>
          <br>
          <input class=form_in id="email" type="email" name="email" value="{{ old('email') }}" required>
          @error('email')
          <p class="error">{{ $message }}</p>
          @enderror
          <br>
          <label class="label" for="password">パスワード</label>
          <br>
          <input class=form_in id="password" type="password" name="password" required>
           @error('password')
          <p class="error">{{ $message }}</p>
          @enderror
          <br>
          <input class="log_form_button" type="submit" value="ログイン">
        </form>
      <a class="register_non" href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>