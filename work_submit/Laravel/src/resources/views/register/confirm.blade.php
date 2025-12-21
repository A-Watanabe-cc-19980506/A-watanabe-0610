<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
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
                        <div class="confirm_text">{{ $displayData['last_name_kana'] }}</div>
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">メイ</label>
                        <div class="confirm_text">{{ $displayData['first_name_kana'] }}</div>
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label">姓</label>
                        <div class="confirm_text">{{ $displayData['last_name_kanji'] }}</div>
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">名</label>
                        <div class="confirm_text">{{ $displayData['first_name_kanji'] }}</div>
                    </div>
                </div>
            </div>
            <label class="input_label">メールアドレス</label>
            <div class="confirm_text_last">{{ $displayData['email'] }}</div>

            <input class="submit_btn" type="submit" value="登録する">
        </form>

        <form action="{{ route('register.index') }}" method="GET">
            <input class="back_btn" type="submit" value="戻る">
        </form>

    </div>
</body>
</html>
