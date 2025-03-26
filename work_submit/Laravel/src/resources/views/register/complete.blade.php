<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_wrap">
      <h2>ユーザー登録が完了しました。</h2>
      <a href="{{ route('work.index') }}" class="register_btn_complete">トップへ戻る</a>
      <a href="{{ route('register.sign_in') }}" class="login_btn">ログイン</a>
    </div>
  </body>
</html>