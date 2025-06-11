<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('/css/register_input.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>

        <!--カナ-->
        <div class="input_row bottom_30">
            <div class="input_part">
                <label class="input_label" for="last_name_kana">セイ</label>
                <input class="text_input" type="text" id="last_name_kana" name="last_name_kana" value="{{ $input['last_name_kana'] }}" required maxlength="30">
            </div>
            <div class="input_part">
                <label class="input_label" for="first_name_kana">メイ</label>
                <input class="text_input" type="text" id="first_name_kana" name="first_name_kana" value="{{ $input['first_name_kana'] }}" required maxlength="30">
            </div>
        </div>
        <!--漢字-->
        <div class="input_row bottom_30">
            <div class="input_part">
                <label class="input_label" for="last_name_kanji">姓</label>
                <input class="text_input" type="text" id="last_name_kanji" name="last_name_kanji" value="{{ $input['last_name_kanji'] }}" required maxlength="30">
            </div>
            <div class="input_part">

                <label class="input_label" for="first_name_kanji">名</label>
                <input class="text_input" type="text" id="first_name_kanji" name="first_name_kanji" value="{{ $input['first_name_kanji'] }}" required maxlength="30">
            </div>
        </div>
        <!--メールアドレス-->
        <div class="bottom_30">
            <label class="input_label" for="email">メールアドレス</label>

            <input class="text_input" type="email" id="email" name="email" value="{{ $input['email'] }}" required>
        </div>
        <form method="post" action="{{ route('register.complete') }}" style="margin-bottom: 15px;">
            @csrf
            <!--登録ボタン-->
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <!--戻るボタン-->
        <div>
            <button class="back_btn" type="button" onClick="history.back()">戻る</button>
        </div>


    </div>
</body>

</html>