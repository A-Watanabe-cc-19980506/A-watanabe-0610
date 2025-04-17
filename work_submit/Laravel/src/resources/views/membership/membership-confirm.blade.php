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
                            <p class="input-name">{{$validated['last_name_kana']??''}}</p>
                        </div>
                        <div class="input-item">
                            <p class="sub-title">メイ</p>
                            <p class="input-name"> {{$validated['first_name_kana']??''}}</p>
                        </div>
                    </div>
                    <div class="input-row kanji">
                        <div class="input-item lastname">
                            <p class="sub-title">姓</p>
                            <p class="input-name"> {{ $validated['last_name_kanji']??''}}</p>
                        </div>
                        <div class="input-item">
                            <p class="sub-title">名</p>
                            <p class="input-name">{{$validated['first_name_kanji']??''}}</p>
                        </div>
                    </div>
                    <div class="txt-row">
                        <p class="sub-title">メールアドレス</p>
                        <p class="input-name">{{$validated['email']??''}}</p>
                    </div>
                    <button class="submit-btn" type="submit" value="done" name="done">登録</button>
                    <button class="back-btn" type="submit" value="back" name="back">戻る</button>
                </div>
            </form>
    </body>
</html>