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
        <a href="{{ route('user.index') }}"><img src="{{ asset('img/logo.jpg')}}" alt="ロゴ画像" class="logo"></a>
      </div>
      <div class="center-section">
      </div>
      <!--ログイン後表示-->
      @auth
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
            @if(Auth::user()->isAdmin())
              <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理者画面</a></li>
            @endif
            <li class="header_li">
              <form class="logout_form" method="POST" action="{{ route('logout') }}">
                @csrf
                <input type="submit" name="tab_item" id="logout_input">
                <label for="logout_input" class="logout_a">ログアウト</label>
              </form>
          </ul>
        </div>
      @endauth
      <!--ログアウト後表示-->
      @guest
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
          </ul>
        </div>
      @endguest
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
        @foreach ($products as $product)
          <div class="triple_div_child">
            <a class="product_link" href="{{ route('product.show', $product->id) }}">
              <div class="product_list_div">
                <div class="product_upper">
                  <img src="{{ asset('img/category/' . optional($product->category)->category_img_path) }}"
                    class="product_img">
                </div>
                <div class="product_bottom">
                  <span class="product_name compact">{{ $product->name }}</span>&nbsp;&nbsp;
                  <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                </div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
    <!-- お気に入り -->
    @auth
      @if($favoriteProducts->isEmpty())
        <div id="favorite_content" style="display: block;">
          お気に入り登録されている商品はありません。
        </div>
      @else
        <div id="favorite_content" style="display: block;">
          <div class="triple_div_parent">
            @foreach ($favoriteProducts as $product)
              <div class="triple_div_child">
                <a class="product_link" href="{{ route('product.show', $product->id) }}">
                  <div class="product_list_div">
                    <div class="product_upper">
                      <img src="{{ asset('img/category/' . optional($product->category)->category_img_path) }}"
                        class="product_img">
                    </div>
                    <div class="product_bottom">
                      <span class="product_name compact">{{ $product->name }}</span>&nbsp;&nbsp;
                      <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    @endauth
    @guest
        <div id="favorite_content" style="display: block;">
          お気に入り機能はログインするとご利用できます。
        </div>
      </div>
    @endguest
  <!-- カテゴリ -->
  <div id="category_content">
    <div class="triple_div_parent">
      @foreach ($categories as $category)
        <div class="triple_div_child">
          <a class="product_link" href="{{ route('category.show', $category->id) }}">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="{{ asset('img/category/' . $category->category_img_path) }}" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
              <span>{{ $category->category }}</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
  </div>
  <script src="{{ asset('/js/top.js') }}"></script>

</body>

</html>