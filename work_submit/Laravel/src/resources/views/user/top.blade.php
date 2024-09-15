<html lang="ja">
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user/top.css') }}">
  </head>
  <body>
    <header class="main-header">
      <div class="header-container">
        <div class="start-section">
          <a href="{{ route('user.top') }}">
            <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
          </a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
          <ul class="header-menu">
            <li class="menu-item"><a class="menu-link" href="{{ route('user.notification.list') }}">お知らせ</a></li>
            @auth
              <!-- 認証されたユーザーが管理者かどうかを確認 -->
              @if( Auth::user()->role === 1 )
                <!-- 管理者ダッシュボードへのリンクを表示 -->
                <li><a class="menu-link" href="{{ route('admin.index') }}">管理画面</a></li>
              @endif
              <li class="menu-item">
                <a class="menu-link" href="{{ route('user.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  ログアウト
                </a>
                <form id="logout-form" action="{{ route('user.logout') }}" method="POST" style="display: none;">
                  @csrf
                </form>
              </li>
              @else
              <li class="menu-item"><a class="menu-link" href="{{ route('user.login') }}">ログイン</a></li>
              <li class="menu-item"><a class="menu-link" href="{{ route('user.registration.index') }}">会員登録</a></li>
            @endauth
          </ul>
        </div>
      </div>
      <div class="products-tab-list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab-label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab-label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab-label" for="category">カテゴリ別</label>
      </div>
    </header>
    <div class="contents">
      <div class="" id="listTab">
        <div class="list_area">
          @foreach($products as $product)
            <div class="product_item">
              <a class="product_link" href="{{ route('user.product.detail',[$product->id]) }}">
                <div class="product_list_div">
                  <div class="product_detail">
                    <img class="product_img" src="{{ asset('/storage/product_image/'. $product->image_path)}}">
                  </div>
                  <span>{{ mb_strimwidth($product->name, 0 , 10 , '…') }}</span>&nbsp;
                  <span>&yen;{{ number_format($product->taxed_price) }}</span>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>
    <div class="favorite_area" id="favoriteTab">
      <!-- お気に入り -->
      <div id="favorite_area" class="favorite tab-contents-item">
        @guest
        <p style="margin-top:0px; margin-bottom: 0px;">お気に入り機能はログインするとご利用できます。</p>
        @elseif(Auth::check())
        @if($favorites->isEmpty())
        <p style="margin-top:0px; margin-bottom: 0px;">お気に入り登録されている商品はありません。</p>
        @else
        <div class="list_area">
          @foreach($favorites as $favorite)
          @if($favorite->product) <!-- お気に入りの商品が存在する場合のみ処理 -->
          <div class="product_item">
            <a class="product_link" href="{{ route('user.product.detail',[$favorite->product->id]) }}">
              <div class="product_detail">
                <img class="product_img" src="{{ asset('/storage/product_image/'. $favorite->product->image_path) }}" alt="{{ $favorite->product->image_path }}">
              </div>
              <span>{{ mb_strimwidth($favorite->product->name, 0 , 10 , '…') }}</span>
              <span>&yen;{{ number_format($favorite->product->taxed_price) }}</span>
            </a>
          </div>
          @endif
          @endforeach
        </div>
        @endif
        @endguest
      </div>
    </div>
    <div class="category" id="categoryTab">
      <!-- カテゴリ -->
      <div class="category">
        <div class="list_area">
          <div class="product_item">
            <a class="product_link" href="{{ route('user.product.category', ['category'=>1]) }}">
              <div class="product_detail">
                <img class="product_img" src="{{ asset('img/category/fashion.jpg')}}">
              </div>
              <span>ファッション</span>
            </a>
          </div>
          <div class="product_item">
            <a class="product_link" href="{{ route('user.product.category', ['category'=>2]) }}">
              <div class="product_detail">
                <img class="product_img" src="{{ asset('img/category/toys.jpg')}}">
              </div>
              <span>ホビー</span>
            </a>
          </div>
          <div class="product_item">
            <a class="product_link" href="{{ route('user.product.category', ['category'=>3]) }}">
              <div class="product_detail">
                <img class="product_img" src="{{ asset('img/category/books.jpg')}}">
              </div>
              <span>書籍</span>
            </a>
          </div>
        </div>
      </div>
    </div>
    <script src="{{ asset('/js/product_tab.js') }}"></script>
  </body>
</html>
