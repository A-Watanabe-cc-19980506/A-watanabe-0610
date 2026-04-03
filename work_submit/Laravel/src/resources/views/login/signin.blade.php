<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  </head>
  <body>
    <div id="container">
      <div class="title">ログイン</div>
      <form id="login-form" method="post" action="{{ route('login.verify') }}">
        <div class="inputs">
          <div class="input-container">
            <div class="label">メールアドレス</div>  
            <input class="box"></input>  
          </div>  
          <div class="input-container">
            <div class="label">パスワード</div>  
            <input class="box"></input>  
          </div>  
        </div>  
        <button class="btns btn-submit" type="submit">ログイン</button>  
          <!-- <a class="btn-login" href="{{ route('top') }}">ログイン</a> -->
        <div class="link-signup">
          <a  href="{{ route('login.signup') }}">会員登録がまだの方はコチラ</a>
        </div>
      </form>  
    </div>
  </body>
</html>