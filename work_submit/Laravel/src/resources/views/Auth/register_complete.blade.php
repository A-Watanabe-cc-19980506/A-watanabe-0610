<html>
<head>
  <meta charset="UTF-8">
  <title>登録完了</title>
  <link rel="stylesheet" href="{{ asset('css/complete.css') }}">
</head>
<body>
 <div id="container">
    <p class="title">ユーザー登録が完了しました。</p>
  <div class="top_btn">
    <a href="{{ route('admin.index') }}">トップへ戻る</a>
    </div>
    <div class="login_btn">
      <a href="{{ route('login') }}">ログイン</a>
    </div>
</body>
</html>