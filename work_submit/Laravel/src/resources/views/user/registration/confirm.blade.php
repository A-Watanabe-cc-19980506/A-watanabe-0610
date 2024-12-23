<html>
    <head>
        <title>登録情報確認</title>
        <link rel="stylesheet" href="{{ asset('css/user/confirm.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="contents">
            <p class="title"><b>以下の内容で登録します。お間違いないですか？</b></p>
            <form method="POST" action="{{ route('complete') }}">
                @csrf
                <div class="name_row">
                    <div class="name_contents">
                        <div class="div_w95">
                            <label class="input_label" for="last_name_kana"><b>セイ</b></label>
                            <input class="input_text" type="text" name="last_name_kana" value="{{$_POST['last_name_kana']}}" readonly>
                        </div>
                    </div>
                    <div class="name_contents">
                        <label class="input_label" for="first_name_kana"><b>メイ</b></label>
                        <input class="input_text" type="text" name="first_name_kana" value="{{$_POST['first_name_kana']}}" readonly>
                    </div>
                </div>
                <div class="name_row">
                    <div class="name_contents">
                        <div class="div_w95">
                            <label class="input_label" for="last_name_kanji"><b>姓</b></label>
                            <input class="input_text" type="text" name="last_name_kanji" value="{{$_POST['last_name_kanji']}}" readonly>
                        </div>
                    </div>
                    <div class="name_contents">
                        <label class="input_label" for="first_name_kanji"><b>名</b></label>
                        <input class="input_text" type="text" name="first_name_kanji" value="{{$_POST['first_name_kanji']}}" readonly>
                    </div>
                </div>
                <div class="div_label">
                    <label class="input_label" for="email"><b>メールアドレス</b></label>
                    <input class="input_w100" type="email" name="email" value="{{$_POST['email']}}" readonly>
                </div>
                <button class="regist_btn" type="submit">登録</button>
                <button class="back_btn" type="submit" name="back" value="back">戻る</button>
            </from>
        </div>
    <body>
</html>