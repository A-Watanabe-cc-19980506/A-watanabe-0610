<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>ログイン</title>
  <link rel="stylesheet" href="{{asset('/css/login.css')}}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  @if(!Auth::check())
    <div id="container">
    <p class="title">ログイン</p>
    <form method="post" action="{{ route('login')}}">
      @csrf
      @error('login_err')
      <div class="error_message">{{ $message }}</div>
    @enderror
      <label class="input_label" for="email">メールアドレス</label>
      <br>
      <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email"
      value="{{ old('email') }}" required>
      @error('email')
      <div class="error_message">{{ $message }}</div>
    @enderror
      <br>
      <label class="input_label" for="password">パスワード</label>
      <br>
      <input class="text_input" id="password" type="password" name="password" required>
      <br>
      @error('password')
      <div class="error_message">{{ $message }}</div>
    @enderror
      <input class="submit_btn" type="submit" value="ログイン">
    </form>
    <a class="regist_link" href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
    </div>
  @else
    <div id="container">
    <p class="title">ログアウト</p>
    <form method="get" action="{{ route('logout') }}">
      @csrf
      <input class="submit_btn" type="submit" value="ログアウト">
    </form>
    </div>
  @endif
</body>

</html>