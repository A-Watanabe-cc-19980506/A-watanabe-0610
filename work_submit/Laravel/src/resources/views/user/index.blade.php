<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>No Name</title>
  <link rel="stylesheet" href="{{asset('/css/top_form.css')}}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <header class="top_area">
    <div class="header_list">
      <div class="start_section">
        <a href="{{ route('index')}}">
          <img src="{{asset('/img/category/logo.png')}}" alt="ロゴ" class="logo">
        </a>
      </div>
      <div class="center_section"></div>
      <div class="end_section">
        <ul class="header_ul">
          <li class="header_li"><a class="li_a" href="{{ route('list') }}">お知らせ</a></li>
          @if(Auth::check())
          @if(Auth::user()->role === 1)
        <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
        @endif
          <li class="header_li"><a class="li_a" href="{{ route('logout')}}">ログアウト</a></li>
      @else
        <li class="header_li"><a class="li_a" href="{{ route('login')}}">ログイン</a></li>
        <li class="header_li"><a class="li_a" href="{{ route('register')}}">会員登録</a></li>
      @endif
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
        @foreach ($products as $product)
      <div class="triple_div_child">
        <a class="product_link" href="{{ route('details', $product->id) }}">
        <div class="product_list_div">
          <div class="product_upper">
          <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
          </div>
          <div class="product_bottom">
          <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
          <span class="product_price">¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>
          </div>
        </div>
        </a>
      </div>
    @endforeach
      </div>
    </div>
    <!-- お気に入り -->

<div id="favorite_content" class="hidden">
  @if(!Auth::check())
    <p>お気に入り機能はログインするとご利用できます。</p>
  @else
    @if($favoriteProducts->isEmpty())
      <p>お気に入り商品はまだ登録されていません。</p>
    @else
      <div class="triple_div_parent">
        @foreach ($favoriteProducts as $product)
          <div class="triple_div_child">
            <a class="product_link" href="{{ route('details', ['product_id' => $product->id]) }}">
              <div class="product_upper">
                <div class="img_space"></div>
                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                <span>¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>
                <div class="img_space"></div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    @endif
  @endif
</div>

    <!-- カテゴリ -->
    <div id="category_content" class="hidden">
      <div class="triple_div_parent">
        <div class="triple_div_child">
          <a class="product_link" href="{{route('category',1) }}">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="img/category/fashion.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
              <span>ファッション</span>
              <div class="img_space"></div>
            </div>
          </a>
        </div>
        <div class="triple_div_child">
          <a class="product_link" href="{{route('category',2) }}">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="img/category/toys.jpg" class="product_img">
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
          <a class="product_link" href="{{route('category',3) }}">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="img/category/books.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
              <span>書籍</span>
              <div class="img_space"></div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
  <script type="text/javascript" src="{{ asset('js/top.js') }}"></script>
</body>