<html>

<head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        @if (Auth::check())
            <div id="container">
                <p class="title">ログアウト</p>
                <form method="get" action="{{ URL('logout') }}">
                    @csrf
                    <input class="submit_btn" type="submit" value="ログアウト">
                </form>
            </div>
        @else
            <p class="title">ログイン</p>
            @error('login_error')
                <p style="color:red;">
                    {{ $message }}
                </p>
            @enderror
            <form method="post" action="{{ Route('login') }}">
                @csrf
                <label class="input_label" for="email">メールアドレス</label>
                <br>
                <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email"
                    value="{{ old('email') }}" required>
                @error('email')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
                <br>
                <label class="input_label" for="password">パスワード</label>
                <br>
                <input class="text_input" id="password" type="password" name="password" required>
                @error('password')
                    <p style="color:red;">{{ $message }}</p>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="ログイン">
            </form>
            <a class="regist_link" href="{{ url('/register') }}">会員登録がまだの方はコチラ</a>
        @endif
    </div>

</body>

</html>