<html>
    <head>
        <meta charset="UTF-8">
        <title>登録完了</title>
        <link rel="stylesheet" href="{{asset('/css/login.css')}}">
    </head>
    <body>
        <div class="content">
            <p class="title">ユーザー登録が完了しました。</p>
            <div class="submit-btn"><a href="{{ route('top') }}" >トップへ戻る</a></div>
            <div class="back-btn"><a href="{{ route('login') }}"  >ログイン</a></div>
        </div>
    </body>
</html>