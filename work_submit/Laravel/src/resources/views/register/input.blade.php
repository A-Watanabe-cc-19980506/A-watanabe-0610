<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('/css/register_input.css') }}">
</head>

<body>
    <div id="container">
        <p class='title'>会員登録</p>
        <form method="post" action="{{ route('register.confirm') }}">
            @csrf
            <!--入力　カナ-->
            <div class="input_row bottom_30">
                <div class="input_part">
                    <label class="input_label" for="last_name_kana">セイ</label>
                    <input class="text_input" type="text" id="last_name_kana" name="last_name_kana" value="{{ old('last_name_kana') }}" required maxlength="30">
                    @error('last_name_kana')
                    <p class="error_msg">{{$message}}</p>
                    @enderror
                </div>
                <div class="input_part">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="text_input" type="text" id="first_name_kana" name="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength="30">
                    @error('first_name_kana')
                    <p class="error_msg">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <!--入力　漢字-->
            <div class="input_row bottom_30">
                <div class="input_part">
                    <label class="input_label" for="last_name_kanji">姓</label>
                    <input class="text_input" type="text" id="last_name_kanji" name="last_name_kanji" value="{{ old('last_name_kanji') }}" required maxlength="30">
                    @error('last_name_kanji')
                    <p class="error_msg">{{$message}}</p>
                    @enderror
                </div>
                <div class="input_part">
                    <label class="input_label" for="first_name_kanji">名</label>
                    <input class="text_input" type="text" id="first_name_kanji" name="first_name_kanji" value="{{ old('first_name_kanji') }}" required maxlength="30">
                    @error('first_name_kanji')
                    <p class="error_msg">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <!--入力　メールアドレス-->
            <div class="bottom_30">
                <label class="input_label" for="email">メールアドレス</label>
                <input class="text_input" type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            @error('email')
            <p class="error_msg bottom_0">{{$message}}</p>
            @enderror
            <!--入力　パスワード-->
            <div class="bottom_30">
                <label class=" input_label" for="password">パスワード</label>
                <input class="text_input" type="password" id="password" name="password" required>
            </div>
            @error('password')
            <p class="error_msg">{{$message}}</p>
            @enderror
            <!--送信ボタン-->
            <input class="submit_btn" type="submit">
        </form>
    </div>
</body>

</html>