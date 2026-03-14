<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン画面</title>
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth/logout.css') }}">
</head>
<body>
    <div class="container">
        @guest
        <h1 class="title">ログイン</h1>
        <div class="login_form">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                @if($errors->has('email'))
                    <p class="error">{{ $errors->first('email') }}</p>
                @endif
                <div class="info_input">
                    <label>メールアドレス</label>
                    <input type="email" name="email" value="{{ old('email')}}" required>
                </div>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="info_input">
                    <label>パスワード</label>
                    <input type="password" name="password" required>
                </div>
                <div class="submit_container">
                    <input class="submit_btn" type="submit" value="ログイン">
                </div>
                <div class="link_container">
                    <a href="{{ route('register') }}">会員登録がまだの方はこちら</a>
                </div>
            </form>
        </div>
        @endguest
        @auth
        <h1 class="title">ログアウト</h1>
        <div class="logout_form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <div class="submit_container">
                    <input class="submit_btn" type="submit" value="ログアウト">
                </div>
            </form>
        </div>
        @endauth
    </div>
</body>
</html>