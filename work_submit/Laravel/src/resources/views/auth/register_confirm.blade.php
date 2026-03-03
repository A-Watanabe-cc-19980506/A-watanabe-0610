<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>登録情報確認</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">

    <!-- CSS読み込み -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div id="container">

        <p class="title">
            以下の内容で登録します。お間違いないですか？
        </p>

        <!-- セイ・メイ -->
        <div class="input_row">

            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">セイ</label>
                    <input type="text" readonly
                        value="{{ $inputs['last_name_kana'] }}"
                        class="readonly_input_small">
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">メイ</label>
                    <input type="text" readonly
                        value="{{ $inputs['first_name_kana'] }}"
                        class="readonly_input_small">
                </div>
            </div>
        </div>

        <!-- 姓・名 -->
        <div class="input_row">

            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">姓</label>
                    <input type="text" readonly
                        value="{{ $inputs['last_name_kanji'] }}"
                        class="readonly_input_small">
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">名</label>
                    <input type="text" readonly
                        value="{{ $inputs['first_name_kanji'] }}"
                        class="readonly_input_small">
                </div>
            </div>
        </div>

        <!-- メール -->
        <label class="input_label">メールアドレス</label>
        <input type="email" readonly
            value="{{ $inputs['email'] }}"
            class="readonly_input_large">

        <!-- 登録 -->
        <form method="post" action="{{ route('register.store') }}">
            @csrf
            <input type="submit" value="登録" class="submit_btn">
        </form>

        <!-- 戻る -->
        <form method="post" action="{{ route('register.back') }}">
            @csrf

            <input type="hidden" name="last_name_kana" value="{{ $inputs['last_name_kana'] }}">
            <input type="hidden" name="first_name_kana" value="{{ $inputs['first_name_kana'] }}">
            <input type="hidden" name="last_name_kanji" value="{{ $inputs['last_name_kanji'] }}">
            <input type="hidden" name="first_name_kanji" value="{{ $inputs['first_name_kanji'] }}">
            <input type="hidden" name="email" value="{{ $inputs['email'] }}">

            <button type="submit" class="back_button">
                戻る
            </button>
        </form>
    </div>
</body>

</html>