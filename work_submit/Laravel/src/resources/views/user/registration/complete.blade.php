<html>
    <head>
        <title>登録完了</title>
        <link rel="stylesheet" href="{{ asset('css/user/complete.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="contents">
            <p class="title"><b>ユーザー登録が完了しました。</b></p>
            <button class="top_btn" type="button" onclick="location.href='{{ route('top')}}'">トップへ戻る</button>
            <br>
            <button class="login_btn" type="button" onclick="location.href='{{ route('login')}}'">ログイン</button>
        </div>
    </body>
</html>