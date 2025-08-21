<html>

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/ragistration.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>

        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name_kana">セイ</label>
                    <input class="text_input" value="{{ session('register_data.last_name_kana') }}" type="text" name="last_name_kana" id="last_name_kana" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="text_input" value="{{ session('register_data.first_name_kana') }}" type="text" name="first_name_kana" id="first_name_kana" readonly>
                </div>
            </div>
        </div>

        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name_kanji">姓</label>
                    <input class="text_input" value="{{ session('register_data.last_name_kanji') }}" type="text" name="last_name_kanji" id="last_name_kanji" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kanji">名</label>
                    <input class="text_input" value="{{ session('register_data.first_name_kanji') }}" type="text" name="first_name_kanji" id="first_name_kanji" readonly>
                </div>
            </div>
        </div>

        <label class="input_label" for="email">メールアドレス</label>
        <input class="text_input_w100" value="{{ session('register_data.email') }}" id="email" type="email" name="email" readonly>

        {{-- 登録ボタンフォーム --}}
        <form method="post" action="{{ route('register.complete') }}">
            @csrf
            <button type="submit" class="submit_btn red_btn">登録</button>
        </form>

        {{-- 戻るボタンフォーム --}}
        <form method="post" action="{{ route('register.back') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ session('register_data.last_name_kana') }}">
            <input type="hidden" name="first_name_kana" value="{{ session('register_data.first_name_kana') }}">
            <input type="hidden" name="last_name_kanji" value="{{ session('register_data.last_name_kanji') }}">
            <input type="hidden" name="first_name_kanji" value="{{ session('register_data.first_name_kanji') }}">
            <input type="hidden" name="email" value="{{ session('register_data.email') }}">
            <button type="submit" class="submit_btn blue_btn">戻る</button>
        </form>
    </div>
</body>

</html>