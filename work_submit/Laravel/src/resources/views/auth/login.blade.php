<!DOCTYPE html>
<html>

<head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
    <div id="main">
        <p class="login">ログイン</p>
        @if (session('login_error'))
            <p class="error_massages">{{ session('login_error') }}</p>
        @endif
        <form method="post" action="{{ route('login') }}">
            @csrf
            <label class="labels" for="email">メールアドレス</label>
            <input class="text email_text" id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
            <p class="error_massages">{{ $message }}</p>
            @endif
            <br>
            <label class="labels" for="password">パスワード</label>
            <br>
            <input class="text" id="password" type="password" name="password" required>
            @error('password')
            <p class="error_massages">{{ $message }}</p>
            @enderror
            <br>
            <input class="submit_button" type="submit" value="ログイン">
        </form>
        <a class="register_link" href="{{ route('register.display') }}">会員登録がまだの方はコチラ</a>
    </div>
</body>

</html>