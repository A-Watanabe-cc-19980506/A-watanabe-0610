<html>
    <head>
        <title>管理画面トップ</title>
        <link rel="stylesheet" href="{{ asset('css/admin_top.css') }}">
    </head>
    <body>
        <div id="container">
            <div class="btns">
                <a class="btn_product" href="{{ route('admin.product.create') }}">商品登録</a>
            </div>  
            <div class="btns">
                <a class="btn_product" href="{{ route('admin.product.list') }}">商品一覧</a>
            </div>  
            <div class="btns">
                <a class="btn_notification" href="{{ route('admin.notification.create') }}">お知らせ登録</a>
            </div>  
            <div class="btns">
                <a class="btn_notification" href="{{ route('admin.notification.list') }}">お知らせ一覧</a>
            </div>  
            <div class="btns">
                <a class="btn_user_top" href="{{ route('user.top') }}">ユーザー画面</a>
            </div>  
        </div>
    </body>
</html>