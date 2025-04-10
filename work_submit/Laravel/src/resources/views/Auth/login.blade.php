<html>
    <head>
        <meta charset="UTF-8">
        <title>ログイン</title>
        <link rel="stylesheet" href="{{asset('/css/login.css')}}">
    </head>
    <body>
        <form method="post" action="{{ route('postlogin') }}">
            @csrf
            <div class="content">
                <p class="title">ログイン</p>
                @if($errors->has('credentials'))
                    <div class="error-ms">{{ $errors->first('credentials') }}</div>
                @endif
                <div class="txt-row">
                    <p class="sub-title">メールアドレス</p>
                    <input class="input-txt" type="email" name="email" value="{{old('email')}}" required>
                    @error('email')
                        <div class="error-ms">{{$message}}</div>
                    @enderror
                </div>
                <div class="txt-row">
                    <p class="sub-title">パスワード</p>
                    <input class="input-txt" type="password" name="password"  required>
                    @error('password')
                        <div class="error-ms">{{$message}}</div>
                    @enderror
                </div>
                <div><input class="submit-btn" type="submit" value="ログイン"></div>
                <div class="membership"><a href="{{ route('registration') }}">会員登録がまだの方はコチラ</a></div>
            </div>
        </form>
    </body>
</html>