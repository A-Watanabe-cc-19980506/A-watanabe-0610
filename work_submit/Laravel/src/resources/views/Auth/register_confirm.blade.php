<html>
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
   <div id="container">
    <p class="title">以下の内容で登録します。お間違いないですか？</p>
    <div class="input_low">
        <div class="input_part">
            <div class="div_w_95">
                <label class="input_label" for="last_name_kana">セイ</label>
                <input class="text_input" value="{{ $data['last_name_kana'] ?? session('register_data.last_name_kana') }}" type="text" name="last_name_kana" id="last_name_kana" readonly>
            </div>
            <div class="div_w_5"></div>
        </div>
        <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <label class="input_label" for="first_name_kana">メイ</label>
                <input class="text_input" value="{{ $data['first_name_kana'] ?? session('register_data.first_name_kana') }}" type="type" name="first_name_kana" id="first_name_kana" readonly>
            </div>
        </div>
    </div>
    <div class="input_low">
        <div class="input_part">
            <div class="div_w_95">
                <label class="input_label" for="last_name_kanji">姓</label>
                <input class="text_input" value="{{ $data['last_name_kanji'] ?? session('register_data.last_name_kanji') }}" type="type" name="last_name_kanji" id="last_name_kanji" readonly>
            </div>
            <div class="div_w_5"></div>
        </div>
        <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <label class="input_label" for="first_name_kanji">名</label>
                <input class="text_input" value="{{ $data['first_name_kanji'] ?? session('register_data.first_name_kanji') }}" type="type" name="first_name_kanji" id="first_name_kanji" readonly>
            </div>
        </div>
    </div>
    <label class="input_label" for="email">メールアドレス</label>
    <br>
    <input class="text_input_w100" value="{{ $data['email'] ?? session('register_data.email') }}" id="email" type="email" name="email" readonly>
    <form method="post" action="{{ route('register.complete') }}">
        @csrf
        <!-- <input type="hidden" name="_token" value=""> -->
        <input class="submit_btn" type="submit" value="登録">
    </form>
    <form method="post" action="{{ route('register.back') }}" style="display:inline;">
        @csrf
        <button type="submit" class="back_btn">戻る</button>
    </form>
    </div>
</body>
</html>