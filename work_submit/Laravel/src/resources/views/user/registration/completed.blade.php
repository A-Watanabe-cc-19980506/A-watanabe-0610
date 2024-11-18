<html lang="ja">
  <head>
    <title>登録完了</title>
    <link rel="stylesheet" href="{{ asset('/css/registration/completed.css') }}">
  </head>
  <body>
    <div id="container">
      <p class="title">ユーザー登録が完了しました。</p>
      <div class="top_btn">
        <a href="{{ route('user.top') }}">トップへ戻る</a>
      </div>
      <div class="login_btn">
        <a class="" href="{{ route('user.login') }}">ログイン</a>
      </div>  
    </div>  
  </body>
</html>
