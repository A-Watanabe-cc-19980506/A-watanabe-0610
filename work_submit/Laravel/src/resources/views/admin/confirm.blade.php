<html>

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{asset('css/register.css')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>

        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">セイ</label>
                    <input class="text_input" type="text" value="{{ $data['last_name_kana'] }}" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">メイ</label>
                    <input class="text_input" type="text" value="{{ $data['first_name_kana'] }}" readonly>
                </div>
            </div>
        </div>

        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">姓</label>
                    <input class="text_input" type="text" value="{{ $data['last_name_kanji'] }}" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">名</label>
                    <input class="text_input" type="text" value="{{ $data['first_name_kanji'] }}" readonly>
                </div>
            </div>
        </div>

        <label class="input_label">メールアドレス</label><br>
        <input class="text_input_w100" type="email" value="{{ $data['email'] }}" readonly>

        <!-- 登録フォーム -->
        <form method="POST" action="{{ route('register.complete') }}">
            @csrf
            <input class="submit_btn" type="submit" value="登録">
        </form>

        <!-- 戻る -->
        <form method="POST" action="{{ route('register.back') }}">
            @csrf
            <button class="back_btn">戻る</button>
        </form>

    </div>
</body>

</html>