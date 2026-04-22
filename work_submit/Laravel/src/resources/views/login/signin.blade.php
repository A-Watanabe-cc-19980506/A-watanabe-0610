<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
  <body>
    <div id="container">
      <div class="title">ログイン</div>
      <form id="login-form" method="post" action="{{ route('login.verify') }}">
        @csrf
        <div class="inputs">
          <div class="input-container">
            <div class="label">メールアドレス</div>  
            <input class="box" id="mail" name="mail" value="{{ old('mail') }}" required>
            <div class="error"> @error('mail'){{ $message }}@enderror</div>
          </div>  
          <div class="input-container">
            <div class="label">パスワード</div>  
            <input class="box" id="password" name="password" type="password" autocomplete="current-password" required>
            <div class="error"> @error('password'){{ $message }}@enderror</div>
          </div>  
        </div>  
        <button class="btns btn-submit" type="submit">ログイン</button>  
        <div class="link-signup">
          <a  href="{{ route('login.signup') }}">会員登録がまだの方はコチラ</a>
        </div>
      </form>  
    </div>
  </body>
</html>