<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area" style="height: 3rem;">
      <div class="header_list" style="padding-top: 8px;">
        <div class="start-section">
          <a href="{{ route('top') }}"><img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="{{ route('notification.list') }}">お知らせ</a></li>
            @can('admin')
            <li><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            <li><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
            @endcan
            @can('user')
            <li class="header_li"><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
            @endcan
            @guest
            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
            @endguest
          </ul>  
        </div>
      </div>
    </header>
    <div id="container">
      <h1 style="text-align:center;">{{$category['category']}}</h1>
      @foreach($products->chunk(3) as $products_row)
        <div class="triple_div_parent">
          @foreach($products_row as $product)
          <div class="triple_div_child">
            <a class="product_link" href="{{ route('product.detail' , $product['id']) }}">
              <div class="product_upper">
                <div class="img_space"></div>
                <img src="{{ asset($product['image_path']) }}" class="product_img">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                <span>{{$product['name']}}</span>&nbsp;&nbsp;
                <span class="product_price"></span>
                <div class="img_space">¥{{ number_format($product['taxed_price']) }}</div>
              </div>
            </a>
          </div>
          @endforeach  
        </div>
      @endforeach             
    </div>
  </body>
</html>