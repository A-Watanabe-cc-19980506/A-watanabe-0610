<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>
        @error('login')
            <p class="error">{{ $message }}</p>
        @enderror
        <form action="{{ route('login.auth') }}" method="post">
            @csrf
            <div class="input_row">
                <label class="input_label" for="email">メールアドレス</label>
                <input class="text_input" type="email" id="email" name="email" value="{{ old('email') }}"
                    required>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="input_row">
                <label class="input_label" for="password">パスワード</label>
                <input class="text_input" type="password" id="password" name="password" required>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <input class="button red" type="submit" value="ログイン">
        </form>
        <a class="regist_link" href="{{ route('register.show') }}">会員登録がまだの方はコチラ</a>
    </div>
</body>

</html>
