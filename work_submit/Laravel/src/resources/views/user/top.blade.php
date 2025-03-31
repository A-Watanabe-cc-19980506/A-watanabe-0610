<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area">
      <div class="header_list">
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
      <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" data-index="1" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item" data-index="2">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item" data-index="3">
        <label class="tab_label" for="category">カテゴリ別</label>
      </div>
    </header>
    <div id="container">
      <!-- 一覧 -->
      <div id="list_content">
        @foreach($products->chunk(3) as $products_row)
        <div class="triple_div_parent">
          @foreach($products_row as $product)
          <div class="triple_div_child">
            <a class="product_link" href="{{ route('product.detail' , $product['id']) }}">
              <div class="product_list_div">
                <div class="product_upper">
                  <img src="{{ asset($product['image_path']) }}" class="product_img">
                </div>
                <div class="product_bottom">
                  <span class="product_name">{{ $product['name'] }}</span>&nbsp;&nbsp;
                  <span class="product_price">¥{{ number_format($product['taxed_price']) }}</span>
                </div>
              </div>
            </a>
          </div>
          @endforeach
        </div>
        @endforeach
      </div>
      <!-- お気に入り -->
      <div id="favorite_content">
        @guest
        <!-- ログイン済でない場合 -->
        お気に入り機能はログインするとご利用できます。
        @endguest
        @auth
        @if($favorites->isEmpty())
          お気に入り登録されている商品はありません。
        @else
          @foreach ( $favorites->chunk(3) as $favorites_row )
          <div class="triple_div_parent">
            @foreach ( $favorites_row as $favorite )
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('product.detail' , $favorite['id']) }}">
                <div class="product_upper">
                  <div class="img_space"></div>
                  <img src="{{ asset($favorite['image_path']) }}" class="product_img">
                  <div class="img_space"></div>
                </div>
                <div class="product_bottom">
                  <div class="img_space"></div>
                  <span>{{ $favorite['name'] }}</span>&nbsp;&nbsp;
                  <span class="product_price">¥{{ number_format($favorite['taxed_price']) }}</span>
                  <div class="img_space"></div>
                </div>
              </a>
            </div>
            @endforeach
          </div>
          @endforeach
        @endif 
        @endauth
      </div>
      <!-- カテゴリ -->
      <div id="category_content">
        @foreach ( $categories->chunk(3) as $categories_row )
        <div class="triple_div_parent">
          @foreach($categories_row as $category)
          <div class="triple_div_child">
            <a class="product_link" href="{{ route('product.category', $category['id']) }}">
              <div class="product_upper">
                <div class="img_space"></div>
                  <img src="{{ asset($category['category_img_path']) }}" class="product_img">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                  <span>{{$category['category']}}</span>&nbsp;&nbsp;
                <div class="img_space"></div>
              </div>
            </a>
          </div>
          @endforeach
        </div>
        @endforeach
      </div>
    </div>
   <script src="{{ asset('js/top.js') }}"></script>
  </body>
</html>