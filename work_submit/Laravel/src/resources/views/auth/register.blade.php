<html>
    <head>
        <title>新規会員登録</title>
        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
  <body>
    <div id="container">
        <p class="title">会員登録</p>
        <form method="post" action="{{ route('confirm') }}">
            @csrf
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">           
                        <label class="input_label2" for="last_name_kana">セイ</label>
                        <input class="text_input2" type="text" value="{{ old('last_name_kana') }}" name="last_name_kana" id="last_name_kana" required maxlength="30">
                        <div>
                            @error('last_name_kana')
                            <p class="error_msg">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label2" for="first_name_kana">メイ</label>
                        <input class="text_input2" type="text" value="{{ old('first_name_kana') }}" name="first_name_kana" id="first_name_kana" required maxlength="30">
                        @error('first_name_kana')
                            <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">           
                        <label class="input_label2" for="last_name_kanji">姓</label>
                        <input class="text_input2" type="text" value="{{ old('last_name_kanji') }}" name="last_name_kanji" id="last_name_kanji" required maxlength="30">
                        @error('last_name_kanji')
                            <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label2" for="first_name_kanji">名</label>
                        <input class="text_input2" type="text" value="{{ old('first_name_kanji') }}" name="first_name_kanji" id="first_name_kanji" required maxlength="30">
                        @error('first_name_kanji')
                            <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <label class="input_label2" for="email">メールアドレス</label>
            <div></div>
            <input class="text_input_w100" id="email" type="email" value="{{ old('email') }}" name="email" required>
            @error('email')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <div></div>
            <label class="input_label2" for="password">パスワード</label>
            <div></div>
            <input class="text_input_w100" id="password" value="{{ old('password') }}" type="password" name="password" required>
            @error('password')
                <p class="error_msg">{{ $message }}</p>
            @enderror
            <div></div>
            <input class="submit_btn2" type="submit">
        </form>
    </div>
  </body>
</html>