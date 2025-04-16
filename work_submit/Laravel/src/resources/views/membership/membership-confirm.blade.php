<html>
    <head>
        <meta charset="UTF-8">
        <title>入力内容確認</title>
        <link rel="stylesheet" href="{{asset('/css/login.css')}}">
    </head>
    <body>
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
            <form method="post" action="{{route('done')}}">
                @csrf
                <div class="content">
                    <div class="input-row">
                        <div class="input-item lastname">
                            <p class="sub-title">セイ</p>
                            <input type="text" class="input-name" name="last_name_kana" value="{{$validated['last_name_kana']??''}}" readonly>
                        </div>
                        <div class="input-item">
                            <p class="sub-title">メイ</p>
                            <input type="text" class="input-name" name="first_name_kana" value="{{$validated['first_name_kana']??''}}" readonly>
                        </div>
                    </div>
                    <div class="input-row kanji">
                        <div class="input-item lastname">
                            <p class="sub-title">姓</p>
                            <input type="text" class="input-name" name="last_name_kanji" value="{{ $validated['last_name_kanji']??''}}" readonly>
                        </div>
                        <div class="input-item">
                            <p class="sub-title">名</p>
                            <input type="text" class="input-name" name="first_name_kanji" value="{{$validated['first_name_kanji']??''}}" readonly>
                        </div>
                    </div>
                    <div class="txt-row">
                        <p class="sub-title">メールアドレス</p>
                        <input type="text" class="input-txt" name="email" value="{{$validated['email']??''}}" readonly>
                    </div>
                    <button class="submit-btn" type="submit" value="done" name="done">登録</button>
                    <button class="back-btn" type="submit" value="back" name="back">戻る</button>
                </div>
            </form>
    </body>
</html>