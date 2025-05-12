@if(Auth::check())
@endif
<html>

<head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width">
</head>

<body>
    <div class="login">
        <b>
            <p class="title">ログイン</p>
        </b>
        @if($errors->has('login_error'))
            <div style="color:red;">
                {{ $errors->first('login_error') }}
            </div><br>
        @endif
        <form method="post" action="{{ route('login') }}">
            <b><label class="label" for="email">メールアドレス</label></b><br>
            <input class="email_text" type="email" name="email" value="" required><br>
            <p style="color:red;">
                @error("email")
                    {{ $message }}
                @enderror
            </p>
            <b><label class="label" for="password">パスワード</label></b><br>
            <input class="password_text" type="password" name="password" value="" required><br>
            <p style="color:red;">
                @error("password")
                    {{ $message }}
                @enderror
            </p>
            <input class="btn" type="submit" value="ログイン">
        </form>
        <a class="link" href="{{ route('regist') }}">会員登録がまだの方はコチラ</a>
    </div>
</body>

</html>