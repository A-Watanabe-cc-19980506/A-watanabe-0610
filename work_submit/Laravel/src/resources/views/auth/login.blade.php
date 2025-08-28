
<html>
  <head>
    <title>ログイン</title>
    <link href="{{ asset('css/user.css') }}" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
        <p class="title">ログイン</p>
        <form method="POST" action="{{ route('login') }}">
            @if ($errors->any())
                <p class="alert alert-danger" style="color: red;">
                    入力された情報に誤りがあります。
                </p>
            @endif
            @csrf  
            <label class="input_label" for="email" style="font-size: 0.9rem; font-weight: bold;">メールアドレス</label>
            <br>
            <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" value="{{ old('email') }}" required>
            <br>
            <label class="input_label" for="password" style="font-size: 0.9rem; font-weight: bold;">パスワード</label>
            <br>
            <input class="text_input" id="password" type="password" name="password" required>
            <br>
            <input class="submit_btn" type="submit" value="ログイン">
        </form>
        <a class="regist_link" href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>