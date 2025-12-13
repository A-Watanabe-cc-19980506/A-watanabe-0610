<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>

        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name_kana">セイ</label>
                    <input class="text_input" value="{{ $data['last_name_kana'] }}" type="text" name="last_name_kana" id="last_name_kana" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="text_input" value="{{ $data['first_name_kana'] }}" type="text" name="first_name_kana" id="first_name_kana" readonly>
                </div>
            </div>
        </div>

        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name_kanji">姓</label>
                    <input class="text_input" value="{{ $data['last_name'] }}" type="text" name="last_name_kanji" id="last_name_kanji" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kanji">名</label>
                    <input class="text_input" value="{{ $data['first_name'] }}" type="text" name="first_name_kanji" id="first_name_kanji" readonly>
                </div>
            </div>
        </div>

        <label class="input_label" for="email">メールアドレス</label>
        <input class="text_input_w100" value="{{ $data['email'] }}" id="email" type="email" name="email" readonly>
        <form method="POST" action="{{ route('register.complete') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
            <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
            <input type="hidden" name="last_name" value="{{ $data['last_name'] }}">
            <input type="hidden" name="first_name" value="{{ $data['first_name'] }}">
            <input type="hidden" name="email" value="{{ $data['email'] }}">
            <input type="hidden" name="password" value="{{ $data['password'] }}">
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <form method="POST" action="{{ route('register.back') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
            <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
            <input type="hidden" name="last_name" value="{{ $data['last_name'] }}">
            <input type="hidden" name="first_name" value="{{ $data['first_name'] }}">
            <input type="hidden" name="email" value="{{ $data['email'] }}">
            <div class="back_btn">
                <button type="submit" >
                    戻る
                </button>
            </div>
        </form>
    </div>
</body>
</html>
