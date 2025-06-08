<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>登録完了</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <div id="container">
        <p class="title">ユーザー登録が完了しました。</p>
        <form action="{{ route('guestShop') }}" method="GET">
            @csrf
            <button class="back_to_top" type="submit">トップへ戻る</button>
        </form>
        <form action="{{ route('login') }}" method="GET">
            @csrf
            <button class="back_btn" type="submit">ログイン</button>
        </form>
    </div>
</body>
</html>

