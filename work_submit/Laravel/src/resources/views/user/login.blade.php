<html>
    <head>
        <title>ログイン</title>
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <p class="title">ログイン</p>
            
            <!-- 認証エラー -->
            @error('login')
                <p class="error">{{ $message }}</p>
            @enderror

            <form method="post" action="{{ route('login.post') }}">
                @csrf

                <!-- メールアドレス -->
                <label class="input_label" for="email">メールアドレス</label><br>
                <input 
                    class="text_input login_mb" 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
                <br>

                <!-- パスワード -->
                <label class="input_label" for="password">パスワード</label><br>
                <input 
                    class="text_input" 
                    id="password" 
                    type="password" 
                    name="password"
                    required
                >
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
                <br>

                <input class="submit_btn" type="submit" value="ログイン">
            </form>

            <a href="{{ route('register.show') }}">会員登録がまだの方はコチラ</a>
        </div>
    </body>
</html>
