<html>

<head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>
          @if ($errors->has('login_error'))
            <div class="error" style="color:red; margin-bottom: 15px;">
                {{ $errors->first('login_error') }}
            </div>
        @endif
        <form method="POST" action="{{route('login.form')}}">
            @csrf
            <label class="input_label" for="email">メールアドレス</label>
            <br>
            <input class="text_input" style="margin-bottom: 20px;" id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
            <div class="error" style="color:red; margin-bottom: 10px;">{{ $message }}</div>
            @enderror
            <br>
            <label class="input_label" for="password">パスワード</label>
            <br>
            <input class="text_input" style="margin-bottom: 20px;" id="password" type="password" name="password" required>
            @error('password')
            <div class="error" style="color:red; margin-bottom: 10px;">{{ $message }}</div>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="ログイン">
            @csrf
        </form>
        <a class="regist_link" href="{{route('register')}}">会員登録がまだの方はコチラ</a>
        @csrf
    </div>
</body>

</html>