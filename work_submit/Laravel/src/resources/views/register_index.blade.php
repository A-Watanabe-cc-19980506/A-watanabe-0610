<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>新規会員登録</title>
        <link rel="stylesheet" href="{{ asset('css/register.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>

    <body>
        <div id="container">
            <p class="title">会員登録</p>

            <form method="post" action="{{ route('register.confirm') }}">
                @csrf

                <div class="input_row">
                    <div class="input_part">
                        <div class="div_w_95">           
                            <label class="input_label" for="last_name_kana">セイ</label>
                            <input class="text_input" type="text" value="{{ old('last_name_kana') }}" name="last_name_kana" id="last_name_kana" required maxlength="30">
                            @error('last_name_kana')
                                <li class="error_msg" style="color: red; list-style: none;">{{ $message }}</li>
                            @enderror
                        </div>
                        <div class="div_w_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_w_5"></div>
                        <div class="div_w_95">
                            <label class="input_label" for="first_name_kana">メイ</label>
                            <input class="text_input" type="text" value="{{ old('first_name_kana') }}" name="first_name_kana" id="first_name_kana" required maxlength="30">
                            @error('first_name_kana')
                                <li class="error_msg" style="color: red; list-style: none;">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="input_row">
                    <div class="input_part">
                        <div class="div_w_95">           
                            <label class="input_label" for="last_name_kanji">姓</label>
                            <input class="text_input" type="text" value="{{ old('last_name_kanji') }}" name="last_name_kanji" id="last_name_kanji" required maxlength="30">
                            @error('last_name_kanji')
                                <li class="error_msg" style="color: red; list-style: none;">{{ $message }}</li>
                            @enderror
                        </div>
                        <div class="div_w_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_w_5"></div>
                        <div class="div_w_95">
                            <label class="input_label" for="first_name_kanji">名</label>
                            <input class="text_input" type="text" value="{{ old('first_name_kanji') }}" name="first_name_kanji" id="first_name_kanji" required maxlength="30">
                            @error('first_name_kanji')
                                <li class="error_msg" style="color: red; list-style: none;">{{ $message }}</li>
                            @enderror
                        </div>
                    </div>
                </div>

                <label class="input_label" for="email">メールアドレス</label>
                    <input class="text_input_w100" id="email" type="email" value="{{ old('email') }}" name="email" required>
                    @error('email')
                        <li class="error_msg" style="color: red; list-style: none;">{{ $message }}</li>
                    @enderror

                <label class="input_label" for="password">パスワード</label>
                    <input class="text_input_w100" id="password" type="password" name="password" required>
                    @error('password')
                        <li class="error_msg" style="color: red; list-style: none;">{{ $message }}</li>
                    @enderror

                <input class="submit_btn" type="submit" value="送信">
            </form>
        </div>
    </body>
</html>