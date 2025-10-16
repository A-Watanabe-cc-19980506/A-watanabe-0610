<html>

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/ragister.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="main">
        <p class="top_text">以下の内容で登録します。お間違いないですか？</p>

        <div class="name_all">
            <div class="name_div">
                <div class="div_w_95">
                    <label class="labels" for="last_name_kana">セイ</label>
                    <input class="text" value="{{ session('register_data.last_name_kana') }}" type="text" name="last_name_kana" id="last_name_kana" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="name_div">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="labels" for="first_name_kana">メイ</label>
                    <input class="text" value="{{ session('register_data.first_name_kana') }}" type="text" name="first_name_kana" id="first_name_kana" readonly>
                </div>
            </div>
        </div>

        <div class="name_all">
            <div class="name_div">
                <div class="div_w_95">
                    <label class="labels" for="last_name_kanji">姓</label>
                    <input class="text" value="{{ session('register_data.last_name_kanji') }}" type="text" name="last_name_kanji" id="last_name_kanji" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="name_div">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="labels" for="first_name_kanji">名</label>
                    <input class="text" value="{{ session('register_data.first_name_kanji') }}" type="text" name="first_name_kanji" id="first_name_kanji" readonly>
                </div>
            </div>
        </div>

        <label class="labels" for="email">メールアドレス</label>
        <input class="text_w_100" value="{{ session('register_data.email') }}" id="email" type="email" name="email" readonly>

        {{-- 登録ボタンフォーム --}}
        <form method="post" action="{{ route('register.completion') }}">
            @csrf
            <button type="submit" class="submit_button red_button">登録</button>
        </form>

        {{-- 戻るボタンフォーム --}}
        <form method="post" action="{{ route('register.back') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ session('register_data.last_name_kana') }}">
            <input type="hidden" name="first_name_kana" value="{{ session('register_data.first_name_kana') }}">
            <input type="hidden" name="last_name_kanji" value="{{ session('register_data.last_name_kanji') }}">
            <input type="hidden" name="first_name_kanji" value="{{ session('register_data.first_name_kanji') }}">
            <input type="hidden" name="email" value="{{ session('register_data.email') }}">
            <button type="submit" class="submit_button blue_button">戻る</button>
        </form>
    </div>
</body>

</html>