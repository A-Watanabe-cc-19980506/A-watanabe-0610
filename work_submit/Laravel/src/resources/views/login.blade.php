<html>
    <head>
        <title>ログイン</title>
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <p class="title">ログイン</p>
            @error('login')
                <div class="login_error">{{ $message }}</div>
            @enderror
            <form method="post" action="{{ route('login') }}">
            @csrf
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <label class="input_label" for="email">メールアドレス</label>
                <br>
                <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="login_error">{{ $message }}</div>
                @enderror
                <br>
                <label class="input_label" for="password">パスワード</label>
                <br>
                <input class="text_input" id="password" type="password" name="password" required>
                @error('password')
                    <div class="login_error">{{ $message }}</div>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="ログイン">
            </form>
            <a class="regist_link" href="{{ route('sign-up.showSignupForm') }}">会員登録がまだの方はコチラ</a>
        </div>
    </body>
<html>