<html>

<head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>

        <form method="POST" action="{{ route('register.confirm') }}">
            @csrf

            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kana">セイ</label>
                        <input class="text_input" type="text" name="last_name_kana" id="last_name_kana" required maxlength="30"
                            value="{{ old('last_name_kana', session('form_data.last_name_kana')) }}">
                        @if ($errors->has('last_name_kana'))
                        <div class="error_msg">{{ $errors->first('last_name_kana') }}</div>
                        @endif
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text" name="first_name_kana" id="first_name_kana" required maxlength="30"
                            value="{{ old('first_name_kana', session('form_data.first_name_kana')) }}">
                        @if ($errors->has('first_name_kana'))
                        <div class="error_msg">{{ $errors->first('first_name_kana') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text" name="last_name_kanji" id="last_name_kanji" required maxlength="30"
                            value="{{ old('last_name_kanji', session('form_data.last_name_kanji')) }}">
                        @if ($errors->has('last_name_kanji'))
                        <div class="error_msg">{{ $errors->first('last_name_kanji') }}</div>
                        @endif
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji" required maxlength="30"
                            value="{{ old('first_name_kanji', session('form_data.first_name_kanji')) }}">
                        @if ($errors->has('first_name_kanji'))
                        <div class="error_msg">{{ $errors->first('first_name_kanji') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <label class="input_label" for="email">メールアドレス</label>
            <input class="text_input_w100" id="email" type="email" name="email" required
                value="{{ old('email', session('form_data.email')) }}">
            @if ($errors->has('email'))
            <div class="error_msg">{{ $errors->first('email') }}</div>
            @endif

            <label class="input_label" for="password">パスワード</label>
            <input class="text_input_w100" id="password" type="password" name="password" required maxlength="50">
            @if ($errors->has('password'))
            <div class="error_msg">{{ $errors->first('password') }}</div>
            @endif

            <input class="submit_btn" type="submit" value="送信">
        </form>
    </div>
</body>

</html>