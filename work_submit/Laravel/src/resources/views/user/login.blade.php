<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ time() }}">
</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>
        @if (session('errorMsg'))
        <p class="error_msg">{{ session('errorMsg') }}</p>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!--メールアドレス-->
            <label class="input_label" for="email">メールアドレス</label><br>
            <input class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required><br>

            <!--パスワード-->
            <label class="input_label" for="password">パスワード</label><br>
            <input class="text_input" id="password" type="password" name="password" required><br>

            <!--ログインボタン-->
            <input class="submit_btn" type="submit" value="ログイン">
        </form>
        <!--会員登録-->
        <a class="regist_link" href="{{ route('register') }}">会員登録がまだの方はこちら</a>
    </div>
</body>

</html>