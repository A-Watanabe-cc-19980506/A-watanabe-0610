<html>
  <head>
    <title>管理画面トップ</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  </head>
  <body>
    <div id="container">
      <div class="btns">
        <a class="btn_product" href="{{ route('admin.products.create') }}">商品登録</a>
      </div>  
      <div class="btns">
<<<<<<< HEAD
        <a class="btn_product" href="{{ route('admin.products.index') }}">商品一覧</a>
      </div>  
      <div class="btns">
        <a class="btn_notification" href="{{ route('admin.notifications.create') }}">お知らせ追加</a>
      </div>  
      <div class="btns">
        <a class="btn_notification" href="{{ route('admin.notifications.index') }}">お知らせ一覧</a>
=======
        <a class="btn_product" href="{{ route('admin.product.index') }}">商品一覧</a>
      </div>  
      <div class="btns">
        <a class="btn_notification" href="{{ route('admin.notification.add') }}">お知らせ登録</a>
      </div>  
      <div class="btns">
        <a class="btn_notification" href="{{ route('admin.notification.index') }}">お知らせ一覧</a>
>>>>>>> submit/20250917/Y_Kawashima/parent
      </div>  
      <div class="btns">
        <a class="btn_user_index" href="{{ route('home.index') }}">ユーザー画面</a>
      </div>  
    </div>
  </body>
</html>