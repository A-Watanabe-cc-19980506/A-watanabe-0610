<html>
    <head>
        <title>完了画面</title>
        <link rel="stylesheet" href="{{ asset('css/complete.css') }}">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <div>
            <div class="complete">ユーザー登録が完了しました。</div>
            <div class="branch">
                <div class="box">
                    <a href="{{ route('admin.users')}}"><input class="button" id="users" type="submit" value="トップへ戻る"></a>
                </div>
                <div class="box">
                    <a href="{{ route('getLogin')}}"><input class="button" id="login" type="submit" value="ログイン"></a>
                </div>
            </div>
        </div>
    </body>
</html>