<html>

<head>
    <title>会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/registration/check.css') }}">
</head>

<body>
    <h1><strong>以下の内容で登録します。お間違いないですか？</strong></h1>
    <div id="container">
        <!-- 会員登録入力フォーム -->
        <form method="post" action="{{ route('complete') }}">
            @csrf
            <!-- 項目 セイメイ -->
            <div class="login_item item_name">
                <!-- セイ -->
                <div class="lastname">
                    <label class="item_title" for="last_name_kana"><strong>セイ</strong></label>
                    <input class="form_name" id="last_name_kana" type="text" name="last_name_kana"
                        value="{{$validated['last_name_kana']}}" required maxlength="30" readonly>
                </div>
                <div class="div_width"></div>
                <!-- メイ -->
                <div class="div_width"></div>
                <div class="firstname">
                    <label class="item_title" for="first_name_kana"><strong>メイ</strong></label>
                    <input class="form_name" id="first_name_kana" type="text" name="first_name_kana"
                        value="{{$validated['first_name_kana']}}" required maxlength="30" readonly>
                </div>
            </div>
            <!-- 項目　姓名 -->
            <div class="login_item item_name">
                <!-- 姓 -->
                <div class="lastname">
                    <label class="item_title" for="last_name_kanji"><strong>姓</strong></label>
                    <input class="form_name" id="last_name_kanji" type="text" name="last_name_kanji"
                        value="{{$validated['last_name_kanji']}}" required maxlength="30" readonly>
                </div>
                <div class="div_width"></div>
                <!-- 名 -->
                <div class="div_width"></div>
                <div class="firstname">
                    <label class="item_title" for="first_name_kanji"><strong>名</strong></label><br>
                    <input class="form_name" id="first_name_kanji" type="text" name="first_name_kanji"
                        value="{{$validated['first_name_kanji']}}" required maxlength="30" readonly>
                </div>
            </div>
            <!-- 項目　メールアドレス -->
            <div class="login_item">
                <label class="item_title" for="email"><strong>メールアドレス</strong></label>
                <input class="form_text" id="email" type="email" name="email" value="{{$validated['email']}}" required
                    readonly>
            </div>
            <!-- 項目　パスワード -->
            <input type="hidden" name="password" value="{{$validated['password']}}">
            <!-- 登録ボタン -->
            <div class="send_button">
                <input class="form_sendbutton" type="submit" value="登録" name="action" />
            </div>
            <!-- 戻るボタン -->
            <div class="send_button">
                <button type="submit" name="back" value="back" class="back_button" formnovalidate>戻る</button>
            </div>
        </form>
    </div>
</body>

</html>