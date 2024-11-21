<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>登録情報確認</title>
    </head>
    <body>
        <form method="post" action="{{ route('auth.register.complete') }}">
            @csrf
            <div class="container">
                <p class="confirm_text">以下の内容で登録します。お間違いないですか？</p>
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_width_95">
                            <label class="input_label">セイ</label>
                            <input id="last_name_kana" class="input_text" type="text" name="last_name_kana" value="{{ old('last_name_kana', $validated['last_name_kana']) }}" readonly>
                        </div>
                        <div class="div_width_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_width_5"></div>
                        <div class="div_width_95">
                            <label class="input_label">メイ</label>
                            <input id="first_name_kana" class="input_text" type="text" name="first_name_kana" value="{{ old('first_name_kana', $validated['first_name_kana']) }}" readonly>
                        </div>
                    </div>
                </div>
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_width_95">
                            <label class="input_label">姓</label>
                            <input id="last_name_kanji" class="input_text" type="text" name="last_name_kanji" value="{{ old('last_name_kanji', $validated['last_name_kanji']) }}" readonly>
                        </div>
                        <div class="div_width_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_width_5"></div>
                        <div class="div_width_95">
                            <label class="input_label">名</label>
                            <input id="first_name_kanji"class="input_text" type="text" name="first_name_kanji" value="{{ old('first_name_kanji', $validated['first_name_kanji']) }}" readonly>
                        </div>
                    </div>
                </div>
                <label class="input_label">メールアドレス</label>
                <br>
                <input id="email"class="input_text_full" type="email" name="email" value="{{ old('email', $validated['email']) }}" readonly>
                <br>
                <div style="display: none;">
                    <label class="input_label" for="password">パスワード</label><br>
                    <input id="password"class="input_text" type="password" name="password" value="{{ old('password', $validated['password']) }}" readonly>
                </div>
                <input type="submit" name="submit" value="登録" class="submit_button">
                <br>
                <input type='button' onclick='history.back()' value='戻る' class="back_button">
            </div>
        </form>
    </body>
</html>
