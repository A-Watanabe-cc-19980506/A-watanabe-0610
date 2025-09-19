<html>
<head>
  <title>登録完了</title>
  <link rel="stylesheet" href="{{ asset('css/ragister.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
  <div id="main">
    <p class="top_text">ユーザー登録が完了しました。</p>
    <div class="back_top_button">
      <a href="{{ route('user.display') }}">トップへ戻る</a>
    </div>
    <div class="login_button">
      <a href="{{ route('login') }}">ログイン</a>
    </div>  
  </div>  
</body>
</html>