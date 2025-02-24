<html>

<head>
    <title>ログイン画面</title>
    <link rel="stylesheet" href="{{ asset('css/user/login.css') }}">
</head>

<body>
    @guest
    <p class="title">ログイン</p>
    <div class="container">
        <!-- ログインフォーム -->
        <form method="post" action="{{ route('postLogin')}}">
            @csrf
            <!-- フォーム全体のエラーメッセージ -->
            @if($errors->has('credentials'))
            <div class="alert alert_danger">
                {{ $errors->first('credentials') }}
            </div>
            @endif
            <div class="login_item">
                <label class="item_title"><strong>メールアドレス</strong></label>
                <input class="form_text" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                <div class="alert alert_danger">{{$message}}</div>
                @enderror
            </div>
            <div class="login_item">
                <label class="item_title"><strong>パスワード</strong></label>
                <input class="form_text" type="password" name="password" required>
                @error('password')
                <div class="alert alert_danger">{{$message}}</div>
                @enderror
            </div>
            <!-- ログインボタン -->
            <div class="send_button">
                <input class="form_sendbutton" type="submit" value="ログイン" name="button">
            </div>
        </form>
        <!-- 会員登録画面へのリンク -->
        <div class="btns">
            <a class="btn_register" href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
        </div>
    </div>
    @endguest
    @auth
    <p class="title">ログアウト</p>
    <div class="container">
        <form method="get" action="{{ route('logout') }}">
            <input class="form_sendbutton" type="submit" value="ログアウト" style="margin-top: 30px;">
        </form>
    </div>
    @endauth
</body>

</html>