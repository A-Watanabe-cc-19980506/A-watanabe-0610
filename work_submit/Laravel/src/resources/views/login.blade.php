<html lang="ja">
    <head>
        <title>ログイン</title>
        <link rel="stylesheet" href="{{ asset('/css/user/login.css') }}">
    </head>
    <body>
        <div id="container">
            @guest
                <p class="title">ログイン</p>
                @error('error')
                    <p class="error">{{ $message }}</p>
                @enderror
                <form method="post" action="{{ route('user.login') }}">
                    @csrf
                    <label class="text_label" for="email">メールアドレス</label>
                    <br>
                    <input style="margin-bottom: 20px;" class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                    <br>
                    <label class="text_label" for="password">パスワード</label>
                    <br>
                    <input class="text_input" id="password" type="password" name="password" required>
                    <br>
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                    <input class="submit_btn" type="submit" value="ログイン">
                </form>
                <a class="registration_link" href="{{route('user.registration.index')}}">会員登録がまだの方はコチラ</a>
            @else
                @if( Auth::check())
                    <p class="title">ログアウト</p>
                    <form id="logout-form" method="post" action="{{ route('user.logout') }}" style="display: none;">
                        @csrf
                        <button class="submit_btn" type="submit">
                            ログアウト
                        </button>              
                    </form>
                @endif
            @endguest
        </div>
    </body>
</html>
