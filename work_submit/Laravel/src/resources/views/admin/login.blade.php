<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width">
  </head>
  <body>
    <div class="login">
      <b><p class="title">ログイン</p></b>
      <form method="post" action="/user">
        <b><label class="label" for="email">メールアドレス</label></b><br>
        <input class="email_text" type="email" name="email" value="" required><br>
        <b><label class="label" for="password">パスワード</label></b><br>
        <input class="password_text" type="password" name="password" value="" required><br>
        <input class="btn" type="submit" value="ログイン">
      </form>
      <a class="link" href=http://localhost:8081/regist>会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>