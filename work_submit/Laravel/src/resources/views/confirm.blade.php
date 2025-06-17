
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <div class="half_width">
            <div class="width_50">
                <div class="width_95">
                    <label class="label" for="last_name_kana">セイ</label><br>
                    <input id="last_name_kana" class="text_input" type='text' value="{{ $inputs['last_name_kana'] }}" readonly>
                </div>
                <div class="width_5"></div>
            </div>
            <div class="width_50">
                <div class="width_5"></div>
                <div class="width_95">
                    <label class="label" for="first_name_kana">メイ</label><br>
                    <input id="first_name_kana" class="text_input" type='text' value="{{ $inputs['first_name_kana'] }}" readonly>
                </div>
            </div>
        </div>
        <div class="half_width">
            <div class="width_50">
                <div class="width_95">
                    <label class="label" for="last_name">姓</label><br>
                    <input id="last_name" class="text_input" type='text' value="{{ $inputs['last_name'] }}" readonly>
                </div>
                <div class="width_5"></div>
            </div>
            <div class="width_50">
                <div class="width_5"></div>
                <div class="width_95">
                    <label class="label" for="first_name">名</label><br>
                    <input id="first_name" class="text_input" type='text' value="{{ $inputs['first_name'] }}" readonly>
                </div>
            </div>
        </div>
        <div>
            <label class="label" for="email">メールアドレス</label><br>
            <input id="email" class="text_input_w100" type='email' value="{{ $inputs['email'] }}" readonly>
        </div>
        <form action="{{ route('register.process') }}" method="POST">
            @csrf
            <button class="submit_btn" type="submit">登録</button>
        </form>
        <button class="back_btn" type="submit" onclick="history.back()">戻る</button>
    </div>
</body>
</html>
