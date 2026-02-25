<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン画面</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">ログイン</h1>
        <div class="login_form">
            <form action="{{ route('login_post') }}" method="POST" novalidate>
                @csrf
                <div class="info_input">
                    <label>メールアドレス</label>
                    <input type="email" name="email">
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="info_input">
                    <label>パスワード</label>
                    <input type="password" name="password">
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="submit_container">
                    <input class="submit_btn" type="submit" value="ログイン">
                </div>
                <a class="register_link" href="/register">会員登録がまだの方はこちら</a>
            </form>
        </div>
    </div>
</body>
</html>