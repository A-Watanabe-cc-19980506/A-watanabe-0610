<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>管理画面トップ</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
    <div id="container">
        <div class="btns">
            <a class="btn_product" href="{{ route('admin.products.create') }}">商品登録</a>
        </div>
        <div class="btns">
            <a class="btn_product" href="{{ route('admin.products.index') }}">商品一覧</a>
        </div>
        <div class="btns">
            <a class="btn_notification" href="{{ route('admin.notifications.create') }}">お知らせ登録</a>
        </div>
        <div class="btns">
            <a class="btn_notification" href="{{ route('admin.notifications.index') }}">お知らせ一覧</a>
        </div>
        <div class="btns">
            <a class="btn_user_index" href="{{ route('user.dashboard') }}">ユーザー画面</a>
        </div>
    </div>
</body>

</html>