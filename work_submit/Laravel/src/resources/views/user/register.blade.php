<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}?v={{ time() }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>

        <form method="post" action="{{ route('confirm') }}">
            @csrf
            <!--セイ-->
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kana">セイ</label>
                        <input class="text_input" type="text" name="last_name_kana" id="last_name_kana" value="{{ old('last_name_kana') }}" required maxlength="30">
                        @error('last_name_kana')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <!--メイ-->
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text" name="first_name_kana" id="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength="30">
                        @error('first_name_kana')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <!--姓-->
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text" name="last_name_kanji" id="last_name_kanji" value="{{ old('last_name_kanji') }}" required maxlength="30">
                        @error('last_name_kanji')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <!--名-->
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji" value="{{ old('first_name_kanji') }}" required maxlength="30">
                        @error('first_name_kanji')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <!--メール-->
            <label class="input_label" for="email">メールアドレス</label>
            <input class="text_input_w100" type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <!--パスワード-->
            <label class="input_label" for="password">パスワード</label>
            <input class="text_input_w100" type="password" name="password" id="password" required>
            @error('password')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <input class="submit_btn" type="submit" value="送信">
        </form>
    </div>
</body>

</html>