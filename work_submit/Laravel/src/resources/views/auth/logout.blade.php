<html>
  <head>
    <title>ログアウト</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <meta http-equiv="refresh" content="0;url={{ route('work.index') }}">
  </head>
  <body>
    <div class="register_wrap">
      <h2>ログアウト</h2>
      <a href="{{ route('work.index') }}" class="register_btn_complete">ログアウト</a>
    </div>
  </body>
</html>