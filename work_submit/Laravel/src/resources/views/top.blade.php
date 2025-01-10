<html>
  <head>
    <title>No Name</title>
  </head>
  <body>
    <h1>トップ画面</h1>
    @auth
      <p>認証済みのユーザー専用のメッセージです。</p>
    @endauth
    @guest
      <p>ゲスト向けのメッセージです。</p>
    @endguest
  </body>
</html>