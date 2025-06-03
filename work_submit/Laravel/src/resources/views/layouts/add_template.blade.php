<html>

<head>
    <title>@yield('title')</title>
    <link rel="stylesheet" href=@yield('css')>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <form method=@yield('method') action=@yield('action') enctype="multipart/form-data">
            @csrf
            @yield('code')
        </form>
        <div class="back_btn">
            <a href=@yield('href')>戻る</a>
        </div>
    </div>
</body>

</html>