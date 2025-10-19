<html>
    <head>
        <title>新規会員登録</title>
        <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <p class="title">会員登録</p>

            <form method="POST" action="{{ route('register.confirm') }}">
                @csrf

                <!-- セイ・メイ -->
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_w_95">
                            <label class="input_label" for="last_name_kana">セイ</label>
                            <input class="text_input" 
                                type="text" 
                                name="last_name_kana" 
                                id="last_name_kana" 
                                value="{{ old('last_name_kana') }}" 
                                required maxlength="30">
                            @error('last_name_kana')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                        <div class="div_w_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_w_5"></div>
                        <div class="div_w_95">
                            <label class="input_label" for="first_name_kana">メイ</label>
                            <input class="text_input" 
                                type="text" 
                                name="first_name_kana" 
                                id="first_name_kana" 
                                value="{{ old('first_name_kana') }}" 
                                required maxlength="30">
                            @error('first_name_kana')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 姓・名 -->
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_w_95">
                            <label class="input_label" for="last_name_kanji">姓</label>
                            <input class="text_input" 
                                type="text" 
                                name="last_name_kanji" 
                                id="last_name_kanji" 
                                value="{{ old('last_name_kanji') }}" 
                                required maxlength="30">
                            @error('last_name_kanji')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                        <div class="div_w_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_w_5"></div>
                        <div class="div_w_95">
                            <label class="input_label" for="first_name_kanji">名</label>
                            <input class="text_input" 
                                type="text" 
                                name="first_name_kanji" 
                                id="first_name_kanji" 
                                value="{{ old('first_name_kanji') }}" 
                                required maxlength="30">
                            @error('first_name_kanji')
                                <li class="error_msg">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- メールアドレス -->
                <label class="input_label" for="email">メールアドレス</label>
                <input class="text_input_w100" 
                       id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required>
                @error('email')
                    <li class="error_msg">{{ $message }}</li>
                @enderror

                <!-- パスワード -->
                <label class="input_label" for="password">パスワード</label>
                <input class="text_input_w100" 
                       id="password" 
                       type="password" 
                       name="password" 
                       required
                       minlength="7"
                       maxlength="50">
                @error('password')
                    <li class="error_msg">{{ $message }}</li>
                @enderror
                
                <!-- 送信ボタン -->
                <input class="submit_btn" type="submit" value="送信">
            </form>
            <script>
                // 戻ってきた時にパスワードをクリア
                window.addEventListener('pageshow', function() {
                    if (sessionStorage.getItem('clearPassword') === '1') {
                        const passwordInput = document.getElementById('password');
                        if (passwordInput) passwordInput.value = '';
                        sessionStorage.removeItem('clearPassword');
                    }
                });
            </script>
        </div>
    </body>
</html>
