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
                    <input class="text_input" value="{{ $data['last_name_kana'] }}" type="text" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="text_input" value="{{ $data['first_name_kana'] }}" type="text" readonly>
                </div>
            </div>
        </div>
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label" for="last_name">姓</label>
                    <input class="text_input" value="{{ $data['last_name'] }}" type="text" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name">名</label>
                    <input class="text_input" value="{{ $data['first_name'] }}" type="text" readonly>
                </div>
            </div>
        </div>
        <div class="input_row">
            <div class="mail_input_part">
                <div class="div_w_100">
                    <label class="input_label" for="email">メールアドレス</label>
                    <input class="text_input email_input" value="{{ $data['email'] }}" type="email" name="email" id="email" readonly>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('register.complete') }}">
            @csrf
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a class="back_btn_text" href="{{ route('register') }}">戻る</a>
        </div>
    </div>
</body>

</html>