<html>

<head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @guest
    <h2 class="title">ログイン</h2>
    <!-- 認証エラー -->
    @if($errors->has('failed'))
    <p class="errortext">{{$errors->first('failed')}}</p>
    @endif

    <form method="POST" action="{{ route('auth') }}" class="form">
        @csrf
        <label for="email" class="label">メールアドレス</label>
        <br>
        <input class="login_input" type="email" id="email" name="email" required>
        <br>

        @if($errors->has('email'))
        <p class="error">{{$errors->first('email')}}</p>
        @endif

        <label for="password" class="label">パスワード</label>
        <br>
        <input class="login_input" type="password" id="password" name="password" required>
        <br>

        @if($errors->has('password'))
        <p class="error">{{$errors->first('password')}}</p>
        @endif

        <button type="submit" class="submit">ログイン</button>
    </form>
    <div class="register">
        <a href="{{ route('login.registration') }}">会員登録がまだの方はコチラ</a>
    </div>
    @endguest

    @auth
    <div>
        <h2 class="title">ログアウト</h2>
        <div class="form">
            <button type="submit" class="submit" onclick="location.href='{{ route('logout') }}'">ログアウト</button>
        </div>
    </div>
    @endauth
</body>

</html>