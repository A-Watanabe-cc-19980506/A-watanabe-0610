<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('css/register.css') }}">
        <title>新規会員登録</title>
    </head>
    <body>
        <div class="contents">
            <p class="form_title"><b>会員登録</b></p>
            <form method="POST" action="{{ route('register.confirm') }}">
                @csrf
                <!-- 名前入力 -->
                <div class="input_row">
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label" for="last_name_kana"><b>セイ</b></label>
                            <input class="form_input @error('last_name_kana') is-invalid @enderror" type="text" name="last_name_kana" value="{{ old('last_name_kana') }}" maxlength="30" required>
                            @error('last_name_kana')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="div_w_5"></div>
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label"><b>メイ</b></label>
                            <input class="form_input" name="first_name_kana" type="text" required maxlength="30" value="{{ old('first_name_kana') }}">
                            @error('first_name_kana')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="input_row">
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label"><b>姓</b></label>
                            <input class="form_input" name="last_name_kanji" type="text" required maxlength="30" value="{{ old('last_name_kanji') }}">
                            @error('last_name_kanji')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="div_w_5"></div>
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label"><b>名</b></label>
                            <input class="form_input" name="first_name_kanji" type="text" required maxlength="30" value="{{ old('first_name_kanji') }}">
                            @error('first_name_kanji')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- アドレス入力 -->
                <label class="form_label"><b>メールアドレス</b></label>
                <input class="form_input_text" name="email" type="email" required value="{{ old('email') }}">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

                <!-- パスワード入力 -->
                <label class="form_label"><b>パスワード</b></label>
                <input class="form_input_text" name="password" type="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

                <input type="submit" class="btn" value="送信">
            </form>
        </div>
    </body>
</html>
