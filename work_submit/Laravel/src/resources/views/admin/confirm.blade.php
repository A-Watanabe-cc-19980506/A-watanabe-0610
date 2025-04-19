<html>
    <head>
        <title>登録情報確認</title>
        <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
        <meta name="viewport" content="width=device-width">
    </head>
    <body>
        <div class="confirm">
            <b><p class="title">以下の内容で登録します。お間違いないですか？</p></b>
            <form method="post" action="/complete">
                @csrf
                <div class="input_row">
                    <div class="input_part">
                        <div class="w95">
                            <b><label class="label" for="sei_kana">セイ</label></b>
                            <input type="hidden" name="sei_kana" value="{{ $sei_kana }}">
                            <div class="name_input">
                            <p>{{ $sei_kana }}</p>
                            </div>
                        </div>
                        <div class="w5"></div>
                    </div>
                    <div class="input_part">
                        <div class="w5"></div>
                        <div class="w95">
                            <b><label class="label" for="mei_kana">メイ</label></b>
                            <input type="hidden" name="mei_kana" value="{{ $mei_kana }}">
                            <div class="name_input">
                            <p>{{ $mei_kana }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="input_row">
                    <div class="input_part">
                        <div class="w95">
                            <b><label class="label" for="sei_kanji">姓</label></b>
                            <input type="hidden" name="sei_kanji" value="{{ $sei_kanji }}">
                            <div class="name_input">
                            <p>{{ $sei_kanji }}</p>
                            </div>
                        </div>
                        <div class="w5"></div>
                    </div>
                    <div class="input_part">
                        <div class="w5"></div>
                        <div class="w95">
                            <b><label class="label" for="mei_kanji">名</label></b>
                            <input type="hidden" name="mei_kanji" value="{{ $mei_kanji }}">
                            <div class="name_input">
                            <p>{{ $mei_kanji }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <b><label class="label" for="email">メールアドレス</label></b>
                <input type="hidden" name="email" value="{{ $email }}">
                <div class="mail_pass_input">
                <p>{{ $email }}</p>
                </div>
                <input type="hidden" name="password" value="{{ $password }}">
                <input class="btn" type="submit" value="登録">
                <div class="white"></div>
                <button class="btn_back" type="submit" name='back' value="back">戻る</button>
            </form>
        </div>
    </body>
</html>