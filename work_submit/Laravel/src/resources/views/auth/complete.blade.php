<html>
  <head>
    <title>登録完了</title>
    <link href="{{ asset('css/user.css') }}" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
        <p class="title">ユーザー登録が完了しました。</p>
        <div class="top">
            <a href="{{ route('home') }}">トップへ戻る</a>
        </div> 
        <div class="back_btn">
            <a href="{{ route('login') }}">ログイン</a>
        </div>  
    </div>
  </body>
</html>