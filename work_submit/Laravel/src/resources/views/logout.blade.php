<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログアウト</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <div id="container">
        <p class="title">ログアウト</p>
        <form action="{{ route('logout.shop') }}" method="GET">
            @csrf
            <button class="back_to_top" type="submit">ログアウト</button>
        </form>
    </div>
</body>
</html>