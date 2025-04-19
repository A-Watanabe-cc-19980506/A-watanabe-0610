<html>
    <head>
        <title>新規会員登録</title>
        <link rel="stylesheet" href="{{ asset('css/regist.css') }}">
        <meta name="viewport" content="width=device-width">
    </head>
    <body>
        <div class="registration">
            <b><p class="title">会員登録</p></b>
            <form method="post" action="/confirm">
                @csrf
                <div class="input_row">
                    <div class="input_part">
                        <div class="w95">
                            <b><label class="label" for="sei_kana">セイ</label></b>
                            <input class="name_input" type="text" name="sei_kana" required maxlength="30" value="{{ old('sei_kana') }}">
                            <div class="error">
                            @error('sei_kana')
                            {{ $message }}
                            @enderror
                            </div>
                        </div>
                        <div class="w5"></div>
                    </div>
                    <div class="input_part">
                        <div class="w5"></div>
                        <div class="w95">
                            <b><label class="label" for="mei_kana">メイ</label></b>
                            <input class="name_input" type="text" name="mei_kana" required maxlength="30" value="{{ old('mei_kana') }}">
                            <div class="error">
                            @error('mei_kana')
                            {{ $message }}
                            @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="input_row">
                    <div class="input_part">
                        <div class="w95">
                            <b><label class="label" for="sei_kanji">姓</label></b>
                            <input class="name_input" type="text" name="sei_kanji" required maxlength="30" value="{{ old('sei_kanji') }}">
                            <div class="error">
                            @error('sei_kanji')
                            {{ $message }}
                            @enderror
                            </div>
                        </div>
                        <div class="w5"></div>
                    </div>
                    <div class="input_part">
                        <div class="w5"></div>
                        <div class="w95">
                            <b><label class="label" for="mei_kanji">名</label></b>
                            <input class="name_input" type="text" name="mei_kanji" required maxlength="30" value="{{ old('mei_kanji') }}">
                            <div class="error">
                            @error('mei_kanji')
                            {{ $message }}
                            @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <b><label class="label" for="email">メールアドレス</label></b>
                <input class="mail_pass_input" type="email" name="email" required value="{{ old('email') }}">
                <div class="error">
                            @error('email')
                            {{ $message }}
                            @enderror
                            </div>
                <b><label class="label" for="password">パスワード</label></b>
                <input class="mail_pass_input" type="password" name="password" required>
                <div class="error">
                            @error('password')
                            {{ $message }}
                            @enderror
                            </div>
                <input class="btn" type="submit">
            </form>
        </div>
    </body>
</html>