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
        <input type="hidden" name="login_form" value="login_value">
          <label class="label" for="email">メールアドレス</label>
          <br>
          <input class=form_in id="email" type="email" name="email" required>
          <br>
          <label class="label" for="password">パスワード</label>
          <br>
          <input class=form_in id="password" type="password" name="password" required>
          <br>
          <input class="log_form_button" type="submit" value="ログイン">
        </form>
      <a class="register_non" href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>