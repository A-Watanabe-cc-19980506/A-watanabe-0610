<html>
    <head>
        <meta charset="UTF-8">
        <title>新規会員登録</title>
        <link rel="stylesheet" href="{{asset('/css/login.css')}}">
    </head>
    <body>
              
        <form method="POST" action="{{ route('confirm') }}">
            @csrf
            <div class="content">
                <p class="title">会員登録</p>
                <div class="input-row">
                    <div class="input-item lastname">
                        <p class="sub-title">セイ</p>
                        <input class="input-name" type="text" name="last_name_kana" value="{{old('last_name_kana')}}" required maxlength="30">
                        @error('last_name_kana')
                        <div class="error-ms">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="input-item">
                        <p class="sub-title">メイ</p>
                        <input class="input-name" type="text" name="first_name_kana" value="{{old('first_name_kana')}}" required maxlength="30">
                        @error('first_name_kana')
                        <div class="error-ms">{{$message}}</div>
                        @enderror
                    </div>
                </div>
                <div class="input-row kanji">
                    <div class="input-item lastname">
                        <p class="sub-title">姓</p>
                        <input class="input-name" type="text" name="last_name_kanji" value="{{old('last_name_kanji')}}" required maxlength="30">
                        @error('last_name_kanji')
                        <div class="error-ms">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="input-item">
                        <p class="sub-title">名</p>
                        <input class="input-name" type="text" name="first_name_kanji" value="{{old('first_name_kanji')}}" required maxlength="30">
                        @error('first_name_kanji')
                        <div class="error-ms">{{$message}}</div>
                        @enderror
                    </div>
                </div>
                <div class="txt-row">
                    <p class="sub-title">メールアドレス</p>
                    <input class="input-txt" type="email" name="email" value="{{old('email')}}" required>
                    @error('email')
                    <div class="error-ms">{{$message}}</div>
                    @enderror
                </div>
                <div class="txt-row">
                    <p class="sub-title">パスワード</p>
                    <input class="input-txt" type="password" name="password" required minlength="7" maxlength="50" >
                    @error('password')
                    <div class="error-ms">{{$message}}</div>
                    @enderror
                </div>
                <button class="submit-btn" type="submit" name="btn_confirm" value="submit">送信</button>
            </div>
        </form>
        
    </body>
</html>