<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>ログイン</title>
        <link rel="stylesheet" href="{{ asset('css/register.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <p class="title">ログイン</p>
            <!-- 認証失敗時の共通エラー -->
            @error('login')
                <p style="color:red;">{{ $message }}</p>
            @enderror

            <form method="post" action="{{ route('login') }}">
                @csrf
                
                <label class="input_label" for="email">メールアドレス</label><br>
                <input class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required><br>
                @error('email')
                    <p style="color:red;">{{ $message }}</p>
                @enderror

                <label class="input_label" for="password">パスワード</label><br>
                <input class="text_input" id="password" type="password" name="password" required><br>
                @error('password')
                    <p style="color:red;">{{ $message }}</p>
                @enderror

                <input class="submit_btn" type="submit" value="ログイン">
            </form>
            <a class="regist_link" href="{{ route('register.index') }}">会員登録がまだの方はコチラ</a>
        </div>
  
    </body>
</html>