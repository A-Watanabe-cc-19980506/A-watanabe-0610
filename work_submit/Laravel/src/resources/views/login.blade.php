<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/rogin.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
    <div id="container">
        <p class="title">ログイン</p>
                
            @error('email')
                <p style="color: red;">{{ $message }}</p>
            @enderror    

        <form method="POST" action="{{ route('login') }}">
            @csrf 

            <label class="input_label" for="email">メールアドレス</label>
            <br>
            <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

            
            <br>
            <label class="input_label" for="password">パスワード</label>
            <br>
            <input class="text_input" id="password" type="password" name="password" required>
            
            <br>
            <input class="submit_btn" type="submit" value="ログイン">
        </form>

        <a class="regist_link" href="{{ route('register.index') }}">会員登録がまだの方はコチラ</a>
    </div>
</body>
</html>