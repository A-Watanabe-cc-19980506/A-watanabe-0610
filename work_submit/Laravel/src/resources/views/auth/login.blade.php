<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ログイン</title>

    <link rel="stylesheet" href="https://work.code-strategy.app/CSS/laravel/registration.css">

    <style>
        .text_input_w100 {
            height: 48px;
            box-sizing: border-box;
        }

        .submit_btn {
            height: 48px;
            box-sizing: border-box;
        }

        .error {
            color: red;
            font-size: 0.85rem;
            margin-top: 4px;
            margin-bottom: 10px;
        }
    </style>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>

        <form method="post" action="{{ route('login') }}" novalidate>
            @csrf

            <!-- メールアドレス -->
            <label class="input_label">メールアドレス</label>
            <input class="text_input_w100"
                type="email"
                name="email"
                value="{{ old('email') }}">
            @error('email')
            <div class="error">{{ $message }}</div>
            @enderror

            <!-- パスワード -->
            <label class="input_label">パスワード</label>
            <input class="text_input_w100"
                type="password"
                name="password">
            @error('password')
            <div class="error">{{ $message }}</div>
            @enderror

            <!-- 認証失敗メッセージ -->
            @error('login')
            <div class="error">{{ $message }}</div>
            @enderror

            <!-- ログインボタン -->
            <input class="submit_btn" type="submit" value="ログイン">

        </form>

        <p style="text-align:right; margin-top:20px;">
            <a href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
        </p>

    </div>
</body>

</html>