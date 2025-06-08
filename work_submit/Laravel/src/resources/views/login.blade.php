
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <div id="container">
        <p class="title">ログイン</p>

        <form action="{{ route('login.shop') }}" method="POST">
            @csrf
            <div>
                @error('passwordCheck')
                    <div class="error-message">{{ $message }}</div>
                @enderror
                <label class="label" for="email">メールアドレス</label><br>
                <input id="email" class="text_input_w100" type="email" name="email" value="{{ old('email') }}" required maxlength="255">
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="label" for="password">パスワード</label><br>
                <input id="password" class="text_input_w100" type="password" name="password" required maxlength="255">
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <button class="submit_btn" type="submit">ログイン</button>
            </div>
            <a class="register_link" href="{{route('register.form')}}">会員登録がまだの方はコチラ</a>
        </form>
    </div>