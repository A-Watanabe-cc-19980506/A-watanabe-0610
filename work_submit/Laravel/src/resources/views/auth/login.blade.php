<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-container">
        <h1 class="title">ログイン</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                @error('auth')
                    <span class="error">{{ $message }}</span>
                @enderror

                <label for="email">メールアドレス</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="password">パスワード</label>
                <input type="password" id="password" name="password">
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="login-btn">ログイン</button>
        </form>

        <div class="register-link">
            <a href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
        </div>
    </div>
</body>
</html>

