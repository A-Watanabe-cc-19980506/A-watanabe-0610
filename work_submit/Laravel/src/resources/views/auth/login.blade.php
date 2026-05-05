<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ time() }}">
</head>
<body>

<div class="login-container">

    <h2>ログイン</h2>
    
    @if ($errors->has('auth'))
        <div class="error">
            {{ $errors->first('auth') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <!-- メール -->
        <label>メールアドレス</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            required
            autocomplete="off">

        @error('email')
            <div class="error_msg">{{ $message }}</div>
        @enderror

        <!-- パスワード -->
        <label>パスワード</label>
        <input type="password" name="password"
            required
            autocomplete="current-password">

        @error('password')
            <div class="error_msg">{{ $message }}</div>
        @enderror

        <!-- 送信 -->
        <button type="submit">ログイン</button>

    </form>

    <div class="register-link">
        <a href="/register">会員登録がまだの方はこちら</a>
    </div>

</div>

</body>
</html>