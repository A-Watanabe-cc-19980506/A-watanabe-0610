<html lang="ja">
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('/css/user/header.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/user/category_list.css') }}">
  </head>
  <body>
    <header class="main-header" style="height: 3rem;">
      <div class="header-container" style="padding-top: 8px;">
        <div class="start-section">
          <a href="{{ route('user.top') }}">
            <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
          </a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
          <ul class="header-menu">
            <li class="menu-item">
              <a class="menu-link" href="{{ route('user.notification.list') }}">お知らせ</a>
            </li>
            @auth
              <!-- 認証されたユーザーが管理者かどうかを確認 -->
              @if( Auth::user()->role === 1 )
                <!-- 管理者ダッシュボードへのリンクを表示 -->
                <li>
                  <a class="menu-link" href="{{ route('admin.index') }}">管理画面</a>
                </li>
              @endif
              <li class="menu-item">
                <a class="menu-link" href="{{ route('user.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  ログアウト
                </a>
                <form id="logout-form" method="post" action="{{ route('user.logout') }}" style="display: none;">
                  @csrf
                </form>
              </li>
            @else
              <li class="menu-item">
                <a class="menu-link" href="{{ route('user.login') }}">ログイン</a>
              </li>
              <li class="menu-item">
                <a class="menu-link" href="{{ route('user.registration.index') }}">会員登録</a>
              </li>
            @endauth
          </ul>
        </div>
      </div>
    </header>
    <div class="content">
      <h1 class="category_center">{{ $categoryName }}</h1>
      <div class="list_area">
        @if(empty($products))
        @else
          @foreach($products as $product)
            <div class="product_item">
              <a class="product_link" href="{{ route('user.product.detail', ['id' => $product->id]) }}">
                <div class="product_detail">
                  <img class="product_img" src="{{ asset('/storage/product_image/'. $product->image_path) }}">
                </div>
                <span>{{ mb_strimwidth($product->name, 0, 10, '…') }}</span>&nbsp;
                <span>&yen;{{ number_format($product->taxed_price) }}</span>
              </a>
            </div>
          @endforeach
        @endif
      </div>
    </div>
  </body>
</html>