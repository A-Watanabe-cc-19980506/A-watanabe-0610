<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>新規会員登録</title>

    <link rel="stylesheet" href="https://work.code-strategy.app/CSS/laravel/registration.css">

    <style>
        /* inputの元の余白は触らない */
        .text_input,
        .text_input_w100 {
            height: 48px;
            box-sizing: border-box;
        }

        .submit_btn {
            height: 48px;
            box-sizing: border-box;
        }

        /* エラー表示だけ調整 */
        .error {
            color: red;
            font-size: 0.85rem;
            margin-top: 4px;
            /* inputのすぐ下 */
            margin-bottom: 10px;
            /* 次の項目との間 */
        }
    </style>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>

        <form method="post" action="{{ route('register.confirm') }}" novalidate>
            @csrf

            <!-- セイ・メイ（カナ） -->
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label">セイ</label>
                        <input class="text_input"
                            type="text"
                            name="last_name_kana"
                            value="{{ old('last_name_kana') }}"
                            maxlength="30">
                        @error('last_name_kana')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">メイ</label>
                        <input class="text_input"
                            type="text"
                            name="first_name_kana"
                            value="{{ old('first_name_kana') }}"
                            maxlength="30">
                        @error('first_name_kana')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- 姓・名 -->
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label">姓</label>
                        <input class="text_input"
                            type="text"
                            name="last_name_kanji"
                            value="{{ old('last_name_kanji') }}"
                            maxlength="30">
                        @error('last_name_kanji')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>

                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">名</label>
                        <input class="text_input"
                            type="text"
                            name="first_name_kanji"
                            value="{{ old('first_name_kanji') }}"
                            maxlength="30">
                        @error('first_name_kanji')
                        <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- メールアドレス -->
            <label class="input_label">メールアドレス</label>
            <input class="text_input_w100"
                type="email"
                name="email"
                value="{{ old('email') }}">
            @error('email')
            <div class="error">{{ $message }}</div>
            @enderror

            <!-- パスワード -->
            <label class="input_label">パスワード</label>
            <input class="text_input_w100"
                type="password"
                name="password">
            @error('password')
            <div class="error">{{ $message }}</div>
            @enderror

            <!-- 送信 -->
            <input class="submit_btn" type="submit" value="送信">

        </form>
    </div>
</body>

</html>