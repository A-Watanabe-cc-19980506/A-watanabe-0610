<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}?v={{ time() }}">
</head>
<body>

<div id="container">

    <!-- タイトル -->
    <div class="title">
        以下の内容で登録します。お間違いないですか？
    </div>

    <!-- 登録フォーム -->
    <form method="POST" action="/register/store">
        @csrf

        <!-- セイ メイ -->
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">セイ</label>
                    <div class="confirm_box">{{ $data['sei_kana'] }}</div>
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="input_part_right">
                <div class="div_w_95">
                    <label class="input_label">メイ</label>
                    <div class="confirm_box">{{ $data['mei_kana'] }}</div>
                </div>
            </div>
        </div>

        <!-- 姓 名 -->
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">姓</label>
                    <div class="confirm_box">{{ $data['sei'] }}</div>
                </div>
                <div class="div_w_5"></div>
            </div>

            <div class="input_part_right">
                <div class="div_w_95">
                    <label class="input_label">名</label>
                    <div class="confirm_box">{{ $data['mei'] }}</div>
                </div>
            </div>
        </div>

        <!-- メール -->
        <label class="input_label">メールアドレス</label>
        <div class="confirm_box_full">{{ $data['email'] }}</div>

        <!-- hidden（登録用） -->
        <input type="hidden" name="sei" value="{{ $data['sei'] }}">
        <input type="hidden" name="mei" value="{{ $data['mei'] }}">
        <input type="hidden" name="sei_kana" value="{{ $data['sei_kana'] }}">
        <input type="hidden" name="mei_kana" value="{{ $data['mei_kana'] }}">
        <input type="hidden" name="email" value="{{ $data['email'] }}">
        <input type="hidden" name="password" value="{{ $data['password'] }}">

        <!-- 登録ボタン -->
        <button type="submit" class="submit_btn">登録</button>
    </form>

    <!-- 戻る -->
    <a href="/register" class="back_btn">戻る</a>
</div>

</body>
</html>