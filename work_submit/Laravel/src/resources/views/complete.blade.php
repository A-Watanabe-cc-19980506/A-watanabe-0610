
<!-- 完了画面 complete -->
<html>
  <head>
    <title></title>
     <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="complete_body">
      <p class="complete_user">ユーザー登録が完了しました。</p>
      <div class="complete_btn btn_1">
        <a href="{{ route('register') }}">トップへ戻る</a>
      </div>
      <div class="complete_btn btn_2">
        <a href="{{ route('login') }}">ログイン</a>
      </div>
    </div>
    
  </body>
</html>