<head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
    <div class="container">
        <p class="title">ログイン</p>
        @error('error')
            <p style="color:red;">{{ $errors->first('error') }}</p>
        @enderror
        <form method="POST" action={{ route('login.login') }}>
            @csrf
            <label class="input_label" for="email">
                メールアドレス
            </label>
            <br>
            <input class="input" type="email" style="margin-bottom: 20px" name="email" value="{{ old('email') }}"
                required>
            @error('email')
                <p style="color:red;">{{ $errors->first('email') }}</p>
            @enderror
            <br>
            <label class="input_label">
                パスワード
            </label>
            <br>
            <input class="input" type="password" name="password" required>
            @error('password')
                <p style="color:red;">{{ $errors->first('password') }}</p>
            @enderror
            <br>
            <input class="submit" type="submit" value="ログイン">
        </form>
        <a class="link" href="{{ route('registration.showIndex') }}">会員登録がまだの方はコチラ</a>
    </div>
</body>

</html>
