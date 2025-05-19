<html>

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
    <meta name="viewport" content="width=device-width">
</head>

<body>
    <div class="confirm">
        <b>
            <p class="title">以下の内容で登録します。お間違いないですか？</p>
        </b>
        <form method="post" action="/complete">
            @csrf
            <div class="input_row">
                <div class="input_part">
                    <div class="w95">
                        <b><label class="label" for="sei_kana">セイ</label></b>
                        <input class="name_input" value="{{ $sei_kana }}" type="text" name="sei_kana" readonly>
                    </div>
                    <div class="w5"></div>
                </div>
                <div class="input_part">
                    <div class="w5"></div>
                    <div class="w95">
                        <b><label class="label" for="mei_kana">メイ</label></b>
                        <input class="name_input" value="{{ $mei_kana }}" type="text" name="mei_kana" readonly>
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="w95">
                        <b><label class="label" for="sei_kanji">姓</label></b>
                        <input class="name_input" value="{{ $sei_kanji }}" type="text" name="sei_kanji" readonly>
                    </div>
                    <div class="w5"></div>
                </div>
                <div class="input_part">
                    <div class="w5"></div>
                    <div class="w95">
                        <b><label class="label" for="mei_kanji">名</label></b>
                        <input class="name_input" value="{{ $mei_kanji }}" type="text" name="mei_kanji" readonly>
                    </div>
                </div>
            </div>
            <b><label class="label" for="email">メールアドレス</label></b>
            <input class="mail_pass_input" value="{{ $email }}" type="text" name="email" readonly>
            <input class="btn" type="submit" value="登録">
            <div class="white"></div>
            <button class="btn_back" type="submit" name='back' value="back">戻る</button>
        </form>
    </div>
</body>

</html>