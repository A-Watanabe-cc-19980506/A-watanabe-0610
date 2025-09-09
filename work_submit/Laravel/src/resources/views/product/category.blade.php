
<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area" style="height: 3rem;">
      <div class="header_list" style="padding-top: 8px;">
            <div class="start-section">
                <a href="{{ route('home') }}"><img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    @auth {{-- ユーザーがログインしている場合 --}}
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        @if(isset($is_admin) && $is_admin)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif
                        <li class="logout_li">
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="logout-button-style">ログアウト</button>
                            </form>
                        </li>
                    @else {{-- ユーザーがログインしていない場合 --}}
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li> 
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                    @endauth
                </ul>  
            </div>
        </div>
    </header>
    <div id="container">
        <h1 style="text-align:center;">{{ $category->category }}</h1>
        @foreach($chunkedProducts as $productGroup)
            <div class="triple_div_parent">
            @foreach($productGroup as $product)
                <div class="triple_div_child">
                  <a class="product_link" href="{{ route('product.show', $product->id) }}">
                    <div class="product_upper">
                      <div class="img_space"></div>
                      <img src="{{ $product->image_path }}" class="product_img">
                      <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                      <div class="img_space"></div>
                        <span>{{ mb_strimwidth($product->name, 0, 12, "...") }}</span>&nbsp;&nbsp;
                        <span class="product_price">&yen;{{ number_format(floor($product->price * 1.10)) }}</span>
                      <div class="img_space"></div>
                    </div>
                   </a>
                </div>
                @endforeach 
            </div>
        @endforeach          
        </div>
  </body>
</html>
