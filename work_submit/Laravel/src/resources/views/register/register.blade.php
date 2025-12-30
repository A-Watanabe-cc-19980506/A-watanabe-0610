<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  <title>会員登録</title>
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>

        <form action="{{ route('register.confirm') }}" method="POST">
            @csrf

            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kana">セイ</label>
                        <input class="text_input" type="text" name="last_name_kana" id="last_name_kana"
                            value="{{ old('last_name_kana', $data['last_name_kana'] ?? '') }}" required maxlength="30">
                        @error('last_name_kana')
                            <div>
                                <li class="error_msg">{{ $message }}</li>
                            </div>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text" name="first_name_kana" id="first_name_kana" 
                            value="{{ old('first_name_kana', $data['first_name_kana'] ?? '') }}" required maxlength="30">
                        @error('first_name_kana')
                            <div>
                                <li class="error_msg">{{ $message }}</li>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text" name="last_name_kanji" id="last_name_kanji"
                            value="{{ old('last_name_kanji', $data['last_name_kanji'] ?? '') }}" required maxlength="30">
                        @error('last_name_kanji')
                            <div>
                                <li class="error_msg">{{ $message }}</li>
                            </div>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji"
                            value="{{ old('first_name_kanji', $data['first_name_kanji'] ?? '') }}" required maxlength="30">
                        @error('first_name_kanji')
                            <div>
                                <li class="error_msg">{{ $message }}</li>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <label class="input_label" for="email">メールアドレス</label>
            <input class="text_input_w100" type="email" name="email" id="email" value="{{ old('email', $data['email'] ?? '') }}" required>
            @error('email')
                <li class="error_msg">{{ $message }}</li>
            @enderror

            <label class="input_label" for="password">パスワード</label>
            <input class="text_input_w100" type="password" name="password" id="password" minlength="7" maxlength="50" required>
            @error('password')
                <li class="error_msg">{{ $message }}</li>
            @enderror

            <input class="submit_btn" type="submit" value="送信">
        </form>
    </div>
</body>
