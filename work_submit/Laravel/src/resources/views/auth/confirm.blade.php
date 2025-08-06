<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <form action="{{ route('register.complete') }}" method="post">
            @csrf
            {{-- セイメイ --}}
            <div class="input_row column_item">
                <div class="input_part">
                    <label class="input_label" for="last_name_kana">セイ</label>
                    <input class="register_input" type="text" name="last_name_kana" id="last_name_kana" readonly
                        value="{{ $data['last_name_kana'] }}">
                </div>
                <div class="input_part">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="register_input" type="text" name="first_name_kana" id="first_name_kana" readonly
                        value="{{ $data['first_name_kana'] }}">
                </div>
            </div>
            {{-- 姓名 --}}
            <div class="input_row column_item">
                <div class="input_part">
                    <label class="input_label" for="last_name_kanji">姓</label>
                    <input class="register_input" type="text" name="last_name_kanji" id="last_name_kanji" readonly
                        value="{{ $data['last_name_kanji'] }}">
                </div>
                <div class="input_part">
                    <label class="input_label" for="first_name_kanji">名</label>
                    <input class="register_input" type="text" name="first_name_kanji" id="first_name_kanji" readonly
                        value="{{ $data['first_name_kanji'] }}">
                </div>
            </div>
            {{-- メールアドレス --}}
            <div class="input_row">
                <label class="input_label" for="email">メールアドレス</label>
                <input class="register_input" type="email" name="email" id="email" readonly
                    value="{{ $data['email'] }}">
            </div>
            <input class="button register_button red" type="submit" value="登録">
        </form>
        <form action="{{ route('register.confirm.show') }}" method="GET">
            <input type="hidden" name="back" value="true">
            <button class="button back_button blue" type="submit">戻る</button>
        </form>
    </div>
</body>

</html>
