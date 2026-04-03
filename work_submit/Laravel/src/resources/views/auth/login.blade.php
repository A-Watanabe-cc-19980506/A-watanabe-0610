<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ログイン</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>

        <form method="post" action="{{ route('login') }}">
            @csrf

            <!-- メールアドレス -->
            <label class="input_label">メールアドレス</label>
            <input class="text_input_w100"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required>
            @error('email')
            <div class="error_msg">{{ $message }}</div>
            @enderror

            <!-- パスワード -->
            <label class="input_label">パスワード</label>
            <input class="text_input_w100"
                type="password"
                name="password"
                autocomplete="new-password"
                required>
            @error('password')
            <div class="error_msg">{{ $message }}</div>
            @enderror

            <!-- 認証失敗-->
            @error('login')
            <div class="error_msg">{{ $message }}</div>
            @enderror

            <!-- ログインボタン -->
            <input class="submit_btn" type="submit" value="ログイン">

        </form>

        <p class="register_link">
            <a href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
        </p>

    </div>
</body>

</html>