<!DOCTYPE html>
<html lang="ja">

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}?v={{ time() }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <!--セイ-->
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">セイ</label>
                    <input class="text_input" type="text" value="{{ $data['last_name_kana'] }}" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <!--メイ-->
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">メイ</label>
                    <input class="text_input" type="text" value="{{ $data['first_name_kana'] }}" readonly>
                </div>
            </div>
        </div>
        <!--姓-->
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">姓</label>
                    <input class="text_input" type="text" value="{{ $data['last_name_kanji'] }}" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <!--名-->
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">名</label>
                    <input class="text_input" type="text" value="{{ $data['first_name_kanji'] }}" readonly>
                </div>
            </div>
        </div>
        <!--メールアドレス-->
        <label class="input_label">メールアドレス</label>
        <input class="text_input_w100" type="email" value="{{ $data['email'] }}" readonly>
        <!--完了画面へ-->
        <form method="post" action="{{ route('complete') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
            <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
            <input type="hidden" name="last_name_kanji" value="{{ $data['last_name_kanji'] }}">
            <input type="hidden" name="first_name_kanji" value="{{ $data['first_name_kanji'] }}">
            <input type="hidden" name="email" value="{{ $data['email'] }}">
            <input type="hidden" name="password" value="{{ $data['password'] }}">

            <input class="submit_btn" type="submit" value="登録">
        </form>
        <!--値保持で登録画面へ戻る-->
        <form method="post" action="{{ route('register') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
            <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
            <input type="hidden" name="last_name_kanji" value="{{ $data['last_name_kanji'] }}">
            <input type="hidden" name="first_name_kanji" value="{{ $data['first_name_kanji'] }}">
            <input type="hidden" name="email" value="{{ $data['email'] }}">
            <button class="back_btn" type="submit">戻る</button>
        </form>
    </div>

</body>

</html>