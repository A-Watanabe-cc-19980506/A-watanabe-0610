<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/register.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>新規会員登録</title>
    </head>
    <body class="container">
        <div>
            <p class="title">会員登録</p>
            <form method="post" action="{{ route('auth.register.confirm') }}">
                @csrf
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_width_95">
                            <label>セイ</label>
                            <input class="input_text_half" type="text" name="last_name_kana" value="{{ old('last_name_kana') }}" required maxlength="30">
                            <br>
                            @error('last_name_kana')
                                <span style="color: red;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="div_width_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_width_5"></div>
                        <div class="div_width_95">
                            <label>メイ</label> 
                            <input class="input_text_half" type="text" name="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength="30">
                            <br>
                            @error('first_name_kana')
                                <span style="color: red;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_width_95">
                            <label>姓</label>
                            <input class="input_text_half" type="text" name="last_name_kanji" value="{{ old('last_name_kanji') }}" required maxlength="30">
                            <br>
                            @error('last_name')
                                <span style="color: red;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="div_width_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_width_5"></div>
                        <div class="div_width_95">
                            <label>名</label>
                            <input class="input_text_half" type="text" name="first_name_kanji" value="{{ old('first_name_kanji') }}" required maxlength="30">
                            <br>
                            @error('first_name')
                                <span style="color: red;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <label class="input_label">メールアドレス</label>
                <div></div>
                <input class="input_text_full" type="email" name="email" value="{{ old('email') }}" required>
                <br>
                @error('email')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
                <label class="input_label">パスワード</label>
                <div></div>
                <input class="input_text_full" type="password" name="password" required minlength="7" maxlength="50">
                <br>
                @error('password')
                    <span style="color: red;">{{ $message }}</span>
                @enderror
                <button type="submit" class="submit_button">送信</button>
            </form>
        </div>
    </body>
</html>
