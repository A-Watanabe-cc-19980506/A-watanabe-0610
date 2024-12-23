<html>
    <head>
        <title>ログイン</title>
        <link rel="stylesheet" href="{{ asset('css/login/login.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="contents">
            <p class="title"><b>ログイン</b></p>
            @if($errors->has('false'))
                @foreach($errors->get('false') as $message)
                <p class="error_msg">{{$message}}</p>
                @endforeach
            @endif
            <form method="POST" action="{{ route('login') }}">
            @csrf
                <label class="input_label" for="email"><b>メールアドレス</b></label>
                <br>
                <input class="input_text" type="email" name="email" required value="{{ old('email') }}">
                @if($errors->has('email'))
                    @foreach($errors->get('email') as $message)
                    <p class="error_msg">{{$message}}</p>
                    @endforeach
                @endif                
                <br>
                <label class="input_label" for="password"><b>パスワード</b></label>
                <br>
                <input class="input_text" type="password" name="password" required>
                @if($errors->has('password'))
                    @foreach($errors->get('password') as $message)
                    <p class="error_msg">{{$message}}</p>
                    @endforeach
                @endif
                <br>
                <input class="submit_btn" type="submit" value="ログイン">
            </form>
            <a class="link" href="{{ route('registration') }}">会員登録がまだの方はコチラ</a>
        </div>
    <body>
</html>