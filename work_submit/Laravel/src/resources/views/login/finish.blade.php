<html>
  <head>
    <title>会員登録完了</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
  <body>
    <div id="container-wider">
      <div class="title">ユーザー登録が完了しました。</div>
      <div class="btns-container">
        <a href="{{ route('top') }}" class="btns btn-submit txt-underline">トップへ戻る</a>
        <a href="{{ route('login.signin') }}" class="btns btn-back txt-underline">ログイン</a>
      </div>
    </div>
  </body>
</html>