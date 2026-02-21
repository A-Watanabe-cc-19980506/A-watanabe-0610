<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <link rel="stylesheet" href="https://work.code-strategy.app/CSS/laravel/login.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>
        @error('login')
        <div style="color:red; margin-bottom:20px;">
            {{ $message }}
        </div>
        @enderror

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <label class="input_label" for="email">メールアドレス</label>
            <br>
            <input
                class="text_input"
                style="margin-bottom:20px; height:56px;"
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required>
            <br>

            <label class="input_label" for="password">パスワード</label>
            <br>
            <input
                class="text_input"
                style="margin-bottom:20px; height:56px;"
                id="password"
                type="password"
                name="password"
                required>
            <br>

            <input
                class="submit_btn"
                style="height:56px;"
                type="submit"
                value="ログイン">
        </form>

        <a class="regist_link" href="{{ route('register') }}">
            会員登録がまだの方はコチラ
        </a>
    </div>
</body>

</html>