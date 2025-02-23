<html>

<head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/registration/register.css') }}">
</head>

<body>
    <h1><strong>会員登録</strong></h1>
    <div id="container">
        <!-- 会員登録入力フォーム -->
        <form method="post" action="{{ route('check') }}">
            @csrf
            <!-- 項目 セイメイ -->
            <div class="login_item item_name">
                <!-- セイ -->
                <div class="lastname">
                    <label class="item_title" for="last_name_kana"><strong>セイ</strong></label>
                    <<<<<<< HEAD <input class="form_name" id="last_name_kana" type="text" name="last_name_kana"
                        value="{{ old('last_name_kana') }}" maxlength="30" required>
                        =======
                        <input class="form_name" id="last_name_kana" type="text" name="last_name_kana"
                            value="{{ old('last_name_kana') }}" maxlength="30" required>
                        >>>>>>> a36d1723d6f366cbf78f1509ff6b11866ae29dfa
                        @error('last_name_kana')
                        <div class="alert alert_danger">{{$message}}</div>
                        @enderror
                </div>
                <div class="div_width"></div>
                <!-- メイ -->
                <div class="div_width"></div>
                <div class="firstname">
                    <label class="item_title" for="first_name_kana"><strong>メイ</strong></label>
                    <input class="form_name" id="first_name_kana" type="text" name="first_name_kana"
                        value="{{ old('first_name_kana') }}" maxlength="30" required>
                    @error('first_name_kana')
                    <div class="alert alert_danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
            <!-- 項目　姓名 -->
            <div class="login_item item_name">
                <!-- 姓 -->
                <div class="lastname">
                    <label class="item_title" for="last_name_kanji"><strong>性</strong></label>
                    <input class="form_name" id="last_name_kanji" type="text" name="last_name_kanji"
                        value="{{ old('last_name_kanji') }}" maxlength="30" required>
                    @error('last_name_kanji')
                    <div class="alert alert_danger">{{$message}}</div>
                    @enderror
                </div>
                <div class="div_width"></div>
                <!-- 名 -->
                <div class="div_width"></div>
                <div class="firstname">
                    <label class="item_title" for="first_name_kanji"><strong>名</strong></label><br>
                    <input class="form_name" id="first_name_kanji" type="text" name="first_name_kanji"
                        value="{{ old('first_name_kanji') }}" maxlength="30" required>
                    @error('first_name_kanji')
                    <div class="alert alert_danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
            <!-- 項目　メールアドレス -->
            <div class="login_item">
                <label class="item_title" for="email"><strong>メールアドレス</strong></label>
                <input class="form_text" id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                <div class="alert alert_danger">{{$message}}</div>
                @enderror
            </div>
            <!-- 項目　パスワード -->
            <div class="login_item">
                <label class="item_title" for="password"><strong>パスワード</strong></label>
                <input class="form_text" id="password" type="password" name="password" minlength="7" maxlength="50"
                    required>
                @error('password')
                <div class="alert alert_danger">{{$message}}</div>
                @enderror
            </div>
            <!-- 送信ボタン -->
            <div class="send_button">
                <input class="form_sendbutton" type="submit" value="送信" name="button">
            </div>
        </form>
    </div>
</body>

</html>