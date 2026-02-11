<!DOCTYPE html>
<html lang="ja">

<head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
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
                        <input class="text_input" type="text" value="{{ old('last_name_kana', $data['last_name_kana'] ?? '') }}" name="last_name_kana" id="last_name_kana" required maxlength="30">
                        @error('last_name_kana')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text" value="{{ old('first_name_kana', $data['first_name_kana'] ?? '') }}" name="first_name_kana" id="first_name_kana" required maxlength="30">
                        @error('first_name_kana')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror

                    </div>
                </div>
            </div>
            <br>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text" value="{{ old('last_name_kanji', $data['last_name_kanji'] ?? '') }}" name="last_name_kanji" id="last_name_kanji" required maxlength="30">
                        @error('last_name_kanji')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text" value="{{ old('first_name_kanji', $data['first_name_kanji'] ?? '') }}" name="first_name_kanji" id="first_name_kanji" required maxlength="30">
                        @error('first_name_kanji')
                        <p class="error_msg">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <br>
            <label class="input_label" for="email">メールアドレス</label>
            <br>
            <input class="text_input_w100" id="email" type="email" value="{{ old('email', $data['email'] ?? '') }}" name="email" required>
            @error('email')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <label class="input_label" for="password">パスワード</label>
            <br>
            <input class="text_input_w100" id="password" type="password" name="password" required minlength="7" maxlength="50">
            @error('password')
            <p class="error_msg">{{ $message }}</p>
            @enderror
            <br>
            <input class="submit_btn" type="submit">
        </form>
    </div>
</body>

</html>