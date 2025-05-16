<html>
  <head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
 <body>
  <div id="container">
    <p class="title">ログイン</p>
  <form method="POST" action="/login">
    <input type="hidden" name="_token" value="">
    <label class="input_label" for="email">メールアドレス</label>
    <br>
    <input class="input_label" id="email" type="email" name="email" value required>
    <br>
    <label class="input_label" for="password">パスワード</label>
    <br>
    <input class="input_label" id="password" type="password" name="password" value required>
    <br>
    <button class="login_button" type="submit">ログイン</button>
  </form>
    <a class="regist_link" href="/register">会員登録がまだの方はコチラ</a>
  </div>
 </body>
</html>