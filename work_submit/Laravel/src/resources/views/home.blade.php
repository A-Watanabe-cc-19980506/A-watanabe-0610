<!DOCTYPE html>
<html lang="ja">

<head>
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('css/home.css')}}?v={{ time() }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <header class="top_area">
    <div class="header_list">
      <div class="start-section">
        <a href="{{route('home')}}"><img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo"></a>
      </div>
      <div class="center-section">
      </div>
      <div class="end-section">
        <ul class="header_ul">
          <li class="header_li">
            <a class="li_a" href="{{ route('notification.index') }}">お知らせ</a>
          </li>
          @if(auth()->check())
          @if(auth()->user()->role === 1)
          <li class="header_li">
            <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
          </li>
          @endif
          <li class="header_li">
            <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
          </li>
          @else
          <li class="header_li"><a class="li_a" href="{{ route('login')}}">ログイン</a></li>
          <li class="header_li"><a class="li_a" href="{{route('register')}}">会員登録</a></li>
          @endif
        </ul>
      </div>
    </div>
    <div class="products_tub_list">
      <input id="list" type="radio" name="tab_item" checked="">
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
          <a class="product_link" href="{{ route('product.detail', $product->id) }}">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="{{asset('storage/product/' . $product->image_path) }}" class="product_img" />
              </div>
              <div class="product_bottom">
                <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                <span class="product_price">¥{{ number_format($product->price) }}</span>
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
        <div class="triple_div_parent">
          @foreach (auth()->user()->favoriteProducts as $product)
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                <div class="product_list_div">
                  <div class="product_upper">
                    <img src="{{ asset('storage/product/' . $product->image_path) }}" class="product_img" />
                  </div>
                  <div class="product_bottom">
                    <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                    <span class="product_price">¥{{ number_format($product->price) }}</span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @else
        <p>お気に入り機能はログインするとご利用できます。</p>
      @endauth
    </div>
    <!-- カテゴリ -->
    <div id="category_content">
      <div class="triple_div_parent">
        @foreach ($categories as $category)
        <div class="triple_div_child">
          <a class="product_link" href="{{ route('product.category', $category->id) }}">
            <div class="product_upper">
              <img src="{{ asset($category->category_img_path) }}" alt="{{ $category->category }}" class="product_img">
            </div>
            <div class="product_bottom">
              <span>{{ $category->name }}</span>
            </div>
          </a>
        </div>
        @endforeach
      </div>
    </div>
    <script type="text/javascript" src="{{ asset('js/home.js')}}"></script>

</body>

</html>