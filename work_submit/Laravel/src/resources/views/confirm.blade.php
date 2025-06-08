
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <form action="{{ route('register.process.complete') }}" method="POST">
            @csrf
            <div class="half_width">
                <div class="width_50">
                    <div class="width_95">
                        <label class="label" for="last_name_kana">セイ</label><br>
                        <input id="last_name_kana" class="text_input" type='text' value="{{ $inputs['last_name_kana'] }}" readonly>
                        <input type="hidden" name="last_name_kana" value="{{ $inputs['last_name_kana'] }}">
                    </div>
                    <div class="width_5"></div>
                </div>
                <div class="width_50">
                    <div class="width_5"></div>
                    <div class="width_95">
                        <label class="label" for="first_name_kana">メイ</label><br>
                        <input id="first_name_kana" class="text_input" type='text' value="{{ $inputs['first_name_kana'] }}" readonly>
                        <input type="hidden" name="first_name_kana" value="{{ $inputs['first_name_kana'] }}">
                    </div>
                </div>
            </div>
            <div class="half_width">
                <div class="width_50">
                    <div class="width_95">
                        <label class="label" for="last_name">姓</label><br>
                        <input id="last_name" class="text_input" type='text' value="{{ $inputs['last_name'] }}" readonly>
                        <input type="hidden" name="last_name" value="{{ $inputs['last_name'] }}">
                    </div>
                    <div class="width_5"></div>
                </div>
                <div class="width_50">
                    <div class="width_5"></div>
                    <div class="width_95">
                        <label class="label" for="first_name">名</label><br>
                        <input id="first_name" class="text_input" type='text' value="{{ $inputs['first_name'] }}" readonly>
                        <input type="hidden" name="first_name" value="{{ $inputs['first_name'] }}">
                    </div>
                </div>
            </div>
            <div>
                <label class="label" for="email">メールアドレス</label><br>
                <input id="email" class="text_input_w100" type='email' value="{{ $inputs['email'] }}" readonly>
                <input type="hidden" name="email" value="{{ $inputs['email'] }}">
            </div>
            <div>
                <button class="submit_btn" type="submit">登録</button>
            </div>
        </form>
        <form action="{{ route('register.back') }}" method="GET">
            <button class="back_btn" type="submit">戻る</button>
        </form>
    </div>
</body>
</html>
