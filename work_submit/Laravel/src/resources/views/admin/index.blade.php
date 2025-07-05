<html>
  <head>
    <title>管理画面トップ</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  </head>
  <body>
    @csrf
    <div id="container">
      <div class="btns">
        <a class="btn_product" href="{{ route('products.create') }}">商品登録</a>
      </div>  
      <div class="btns">
        <a class="btn_product" href="{{ route('products.index') }}">商品一覧</a>
      </div>  
      <div class="btns">
        <a class="btn_notification" href="{{ route('notifications.create') }}">お知らせ登録</a>
      </div>  
      <div class="btns">
        <a class="btn_notification" href="{{ route('notifications.index') }}">お知らせ一覧</a>
      </div>  
      <div class="btns">
        <a class="btn_user_index"  href="{{ route('index') }}">ユーザー画面</a>
      </div>  
    </div>
  </body>
</html>