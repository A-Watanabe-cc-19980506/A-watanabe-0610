<html>

<head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>
        <form method="post" action="{{  URL('confirm')  }}">
            @csrf
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kana">セイ</label>
                        <input class="text_input" type="text"
                            value="{{ old('last_name_kana', session('user_data.last_name_kana')) }}"
                            name="last_name_kana" id="last_name_kana" required="" maxlength="30">
                        <div>
                            @error('last_name_kana')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                    <div class="div_w_5">
                    </div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text"
                            value="{{ old('first_name_kana', session('user_data.first_name_kana')) }}"
                            name="first_name_kana" id="first_name_kana" required="" maxlength="30">
                        <div>
                            @error('first_name_kana')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text"
                            value="{{ old('last_name_kanji', session('user_data.last_name_kanji')) }}"
                            name="last_name_kanji" id="last_name_kanji" required="" maxlength="30">
                        <div>
                            @error('last_name_kanji')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                    <div class="div_w_5">
                    </div>
                </div>
                <div class="input_part">
                    <div class="div_w_5">
                    </div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text"
                            value="{{ old('first_name_kanji', session('user_data.first_name_kanji')) }}"
                            name="first_name_kanji" id="first_name_kanji" required="" maxlength="30">
                        <div>
                            @error('first_name_kanji')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <label class="input_label" for="email">メールアドレス</label>
            <div></div>
            <input class="text_input_w100" id="email" type="email"
                value="{{ old('email', session('user_data.email')) }}" name="email" required>
            @error('email')
                <li class="error_msg">{{ $message }}</li>
            @enderror
            <div></div>
            <label class="input_label" for="password">パスワード</label>
            <div></div>
            <input class="text_input_w100" id="password" value="" type="password" name="password" required="">
            @error('password')
                <li class="error_msg">{{ $message }}</li>
            @enderror
            <div></div>
            <input class="submit_btn" type="submit">
        </form>
    </div>
    <script>
        if (window.location.search.includes('confirm=1')) {
            // パラメータを削除（履歴を残さずURL書き換え）
            window.history.replaceState(null, '', window.location.pathname);
        }
    </script>
</body>

</html>