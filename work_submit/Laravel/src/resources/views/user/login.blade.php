<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <!-- ログインしていない状態で表示するページ -->
  @if (!Auth::check())
  <body>
    <div id="container">
      <p class="title">ログイン</p>
      @if($errors->has('credentials'))
        <p style="color: red;">
         {{$errors->first('credentials')}}
        </p>
      @endif
      <form method="post" action="{{ route('login') }}">
       @csrf 
        <label class="input_label" for="email">メールアドレス</label>
        <br>
        <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" value="{{ old('email') }}" required>
        @if($errors->has('email'))
          <p style="color: red;">
           {{$errors->first('email')}}
          </p>
        @endif
        <br>
        <label class="input_label" for="password">パスワード</label>
        <br>
        <input class="text_input" id="password" type="password" name="password" required>
        @if($errors->has('password'))
          <p style="color: red;">
           {{$errors->first('password')}}
          </p>
        @endif
        <br>
        <input class="submit_btn" type="submit" value="ログイン">
      </form>
      <a class="regist_link" href="{{ route('registration.index')}}">会員登録がまだの方はコチラ</a>
    </div>  
  </body>
  @endif
  <!-- ログインした状態でアクセスしたとき表示するページ -->
  @if( Auth::check() )
  <body>
    <div id="container">
      <p class="title">ログアウト</p>
      <form method="get" action="{{ route('logout') }}">
       @csrf
        <input class="submit_btn" type="submit" value="ログアウト">   
      </form>
    </div> 
  </body>
  @endif
</html>