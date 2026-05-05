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
          <a href="{{ route('top') }}">
            <img src="{{ asset('img/category/laravel_shopping/logo.png') }}" alt="ロゴ画像" class="logo">
          </a>        
         </div>
          <!-- ヘッダー切り替え -->
        <div class="center-section">
        </div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li">
              <a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a>
            </li>
            @auth
            @if(auth()->user()->role == 1)
            <li class="header_li">
              <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
            </li>
            @else
            <li class="header_li empty_header_item"></li>
            @endif
            <li class="header_li">
              <form method="POST" action="{{ route('logout') }}" class="logout_form">
                @csrf
                <button type="submit" class="li_a logout_button">ログアウト</button>
              </form>
            </li>
            @else
            <li class="header_li">
              <a class="li_a" href="{{ route('login') }}">ログイン</a>
              </li>
              <li class="header_li">
                <button type="submit" class="li_a logout_button">ログアウト</button>              
              </li>
            @endauth
            </ul>
          </div>
        </div>
      <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
      </div>
    </header>
    <div id="container">
      <!-- 一覧 -->
        <div id="list_content">
          <div class="triple_div_parent">
             @foreach($products as $product)
                <div class="triple_div_child">
                <a class="product_link" href="{{ route('products.detail', $product->id) }}">
                <div class="product_list_div">
                  <div class="product_upper">
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                  </div>
                   <div class="product_bottom">
                    <span class="product_name">{{ $product->name }}</span>
                    <span class="product_price">&yen;{{ number_format($product->taxed_price) }}</span>
                  </div>
                  </div>
                </a>
               </div>
              @endforeach
            </div>
          </div> 
      <!-- お気に入り -->
       <div id="favorite_content">
        @auth
        @if(auth()->user()->favorites->isNotEmpty())
        <div class="triple_div_parent">
          @foreach(auth()->user()->favorites as $product)
          <div class="triple_div_child">
            <a class="product_link" href="{{ route('products.detail', $product->id) }}">
              <div class="product_upper">
                <div class="img_space"></div>
                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                <span>{{ $product->name }}</span>&nbsp;&nbsp;
                <span class="product_price">&yen;{{ number_format($product->price) }}</span>
                <div class="img_space"></div>
              </div>
            </a>
          </div>
          @endforeach
        </div>
        @endif
          {{-- 未登録なら何も表示しない（白紙） --}}
        @else
        お気に入り機能はログインするとご利用できます。
        @endauth
      </div>      
      <!-- カテゴリ -->
      <div id="category_content">
        <div class="triple_div_parent">
              <div class="triple_div_child">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/category/1">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="https://work.code-strategy.app/img/laravel_shopping/category/fashion.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
                <span>ファッション</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
              <div class="triple_div_child">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/category/2">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="https://work.code-strategy.app/img/laravel_shopping/category/toys.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
                <span>ホビー</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
              <div class="triple_div_child">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/category/3">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="https://work.code-strategy.app/img/laravel_shopping/category/books.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
                <span>書籍</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
          </div>
        </div>
    </div>
    <script type="text/javascript" src="{{ asset('js/top.js') }}"></script>
  </body>
</html>