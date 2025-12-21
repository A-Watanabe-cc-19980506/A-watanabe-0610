<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <title>ログイン</title>
</head>
<body>

<div id="container">
    <p class="title">ログイン</p>

    @if ($errors->has('login_error'))
        <p class="error_msg">{{ $errors->first('login_error') }}</p>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="mail">
            <div class="input_part">
                <label class="input_label">メールアドレス</label>
                <input Class="text_input" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            @error('email')
            <div class="error_msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="pass"> 
            <div class="input_part">
                <label class="input_label">パスワード</label>
                <input class="text_input" type="password" name="password" required>
            </div>
            @error('password')
            <div class="error_msg">{{ $message }}</div>
            @enderror
        </div>

        <input class="submit" type="submit" value="ログイン">
    </form>

    <a class="regist_link" href="{{ route('register.index') }}">
        会員登録がまだの方はコチラ
    </a>
</div>

</body>
</html>
