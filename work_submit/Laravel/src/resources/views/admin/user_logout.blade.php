<html>
    <head>
        <title>ログアウト</title>
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <b><p class="title">ログアウト</p></b>
            <form method="get" action="/logout">
                <input class="btn" type="submit" value="ログアウト">
            </form>
        </div>
    </body>
</html>