<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('css/dashbord.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
  <header class="top_area">
    <div class="header_list">

      <div class="start-section">
        <a href="{{ url('/') }}">
          <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
        </a>
      </div>

      <div class="center-section"></div>

      <div class="end-section">
        <ul class="header_ul">

          <li class="header_li">
            <a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a>
          </li>

          @auth
          @if(Auth::user()->isAdmin())
          <li class="header_li">
            <a class="li_a" href="{{ route('admin.dashboard') }}">管理画面</a>
          </li>
          @endif

          <li class="header_li">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="li_a logout_button">
                ログアウト
              </button>
            </form>
          </li>
          @endauth

          @guest
          <li class="header_li">
            <a class="li_a" href="{{ route('login') }}">ログイン</a>
          </li>
          <li class="header_li">
            <a class="li_a" href="{{ route('register') }}">会員登録</a>
          </li>
          @endguest

        </ul>
      </div>
    </div>
  </header>

  <input id="list" type="radio" name="tab_item" checked>
  <input id="favorite" type="radio" name="tab_item">
  <input id="category" type="radio" name="tab_item">

  <div class="products_tub_list">
    <label class="tab_label" for="list">一覧</label>
    <label class="tab_label" for="favorite">お気に入り</label>
    <label class="tab_label" for="category">カテゴリ別</label>
  </div>

  <div id="container">

    <div id="list_content">
      <div class="triple_div_parent">
        @foreach($products as $product)
        <div class="triple_div_child">
          <a class="product_link" href="{{ route('products.show', $product) }}">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name ellipsis">{{ $product->name }}</span>
                <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
              </div>
            </div>
          </a>
        </div>
        @endforeach
      </div>
    </div>

    <div id="favorite_content">
      @auth
      <div class="triple_div_parent">
        @forelse($favorites as $product)
        <div class="triple_div_child">
          <a class="product_link" href="{{ route('products.show', $product->id) }}">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="{{ url('storage/' . $product->image_path) }}" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name ellipsis">{{ $product->name }}</span>
                <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
              </div>
            </div>
          </a>
        </div>
        @empty
        <p>お気に入り登録されている商品はありません。</p>
        @endforelse
      </div>
      @else
      <p>お気に入り機能はログインすると利用できます。</p>
      @endauth
    </div>

    <div id="category_content">
      <div class="triple_div_parent">
        @foreach($categories as $category)
        <div class="triple_div_child">
          <a class="product_link" href="{{ route('categories.products', $category) }}">
            <div class="product_upper">
              <img src="{{ asset('img/category/' . $category->category_img_path) }}" class="product_img">
            </div>
            <div class="product_bottom">
              <span>{{ $category->category }}</span>
            </div>
          </a>
        </div>
        @endforeach
      </div>
    </div>

  </div>

</body>

</html>