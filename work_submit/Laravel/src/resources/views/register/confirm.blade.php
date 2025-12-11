<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('confirm.css') }}">
    <title>確認</title>
</head>
<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label">セイ</label>
                        <input class="text_input" name="last_name_kana" type="text" value="{{ $displayData['last_name_kana'] }}" readonly>
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">メイ</label>
                        <input class="text_input" name="first_name_kana" type="text" value="{{ $displayData['first_name_kana'] }}" readonly>
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label">姓</label>
                        <input class="text_input" name="last_name_kanji" type="text" value="{{ $displayData['last_name_kanji'] }}" readonly>
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">名</label>
                        <input class="text_input" name="first_name_kanji" type="text" value="{{ $displayData['first_name_kanji'] }}" readonly>
                    </div>
                </div>
            </div>
            <label class="input_label">メールアドレス</label>
            <input class="text_input_w100" type="email" value="{{ $displayData['email'] }}" readonly>

            @foreach ($displayData as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach

            <input class="submit_btn" type="submit" value="登録する">
        </form>

        <form action="{{ route('register.index') }}" method="GET">
            @foreach ($displayData as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <input class="back_btn" type="submit" value="戻る">
        </form>

    </div>
</body>
</html>
