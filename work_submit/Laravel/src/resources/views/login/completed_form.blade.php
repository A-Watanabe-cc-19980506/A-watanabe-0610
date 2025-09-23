<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>登録完了</title>
    <link rel="stylesheet" href="{{asset('/css/login/register_form.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      @csrf
      <p class="title">ユーザー登録が完了しました。</p>
        <div class="top_btn">
        <a href="{{ route('index') }}">トップへ戻る</a>
        <div class="login_btn">
          <a href="{{ route('login') }}">ログイン</a>
        </div>
    </div> 
</body>
</html>