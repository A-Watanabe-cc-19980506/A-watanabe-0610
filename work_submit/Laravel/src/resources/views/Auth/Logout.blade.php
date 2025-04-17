<html>
    <head>
        <meta charset="UTF-8">
        <title>ログイン</title>
        <link rel="stylesheet" href="{{asset('/css/login.css')}}">
    </head>
    <body>
        <form method="get" action="{{ route('logout') }}">
            @csrf
            <div class="content">
                <p class="title">ログアウト</p>
                <div><input class="submit-btn" type="submit" value="ログアウト"></div>
            </div>
        </form>
    </body>
</html>