<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
  <body>
    <div id="login_body">
      <p class="title logout_title">ログアウト</p>
      <form method="post" action="{{ route('logout') }}">
        @csrf
        <input class="log_form_button" type="submit" value="ログアウト">
        </form>
    </div>
  </body>
</html>