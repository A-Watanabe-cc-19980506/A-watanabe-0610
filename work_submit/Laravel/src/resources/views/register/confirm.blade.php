<!DOCTYPE html>
<html lang="ja">

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name_kana">セイ</label>
                    <input class="text_input" type="text" value="{{ $data['last_name_kana'] }}" name="last_name_kana" id="last_name_kana" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="text_input" type="text" value="{{ $data['first_name_kana'] }}" name="first_name_kana" id="first_name_kana" readonly>
                </div>
            </div>
        </div>
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name_kanji">姓</label>
                    <input class="text_input" type="text" value="{{ $data['last_name_kanji'] }}" name="last_name_kanji" id="last_name_kanji" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kanji">名</label>
                    <input class="text_input" type="text" value="{{ $data['first_name_kanji'] }}" name="first_name_kanji" id="first_name_kanji" readonly>
                </div>
            </div>
        </div>
        <label class="input_label" for="email">メールアドレス</label>
        <br>
        <input class="text_input_w100" id="email" type="email" value="{{ $data['email'] }}" name="email" readonly>
        <form method="POST" action="/register/complete">
            @csrf
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <br>
        <div class="back_btn">
            <a href="{{ route('register.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>