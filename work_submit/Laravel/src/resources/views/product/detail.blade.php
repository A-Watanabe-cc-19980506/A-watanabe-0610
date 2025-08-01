<html>
  <head>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>
<body>
  <header>
    <header class="header">
    <div class="top_area">
      <div class="office_name">
        <a href="{{ route('top') }}">
          No Name
        </a>
      </div>
      <div class="center_area">
      </div>
      <div class="light_area">
        <ul class="top_3">
          @auth
          <li class="top_li">
            <a href="{{ route('admin.notification.index') }}">お知らせ</a>
          </li>
          <!-- 管理者の時 -->
          @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
          <li class="top_li">
            <a href="{{ route('admin.index') }}">管理画面</a>
          </li>
          @endif
          <li class="top_li">
            <form method="POST" id="logout" action="{{ route('logout') }}">
            @csrf
              <button type="submit">ログアウト
              </button>
            </form>
          </li>
          @endauth

          @guest
          <li class="top_li li_1">
            <a class="li_3" href="{{ route('admin.notification.index') }}">お知らせ</a>
          </li>
          <li class="top_li">
            <a class="li_3" href="{{ route('login') }}">ログイン</a>
          </li>
          <li class="top_li">
            <a class="li_3" href="{{ route('register') }}">会員登録</a>
          </li>
          @endguest
        </ul>
      </div>
    </div>
    <div class="category_3">
      <input id="list" type="radio" name="category_item">
      <label class="category_label">一覧</label>
      <input id="favorite" type="radio" name="category_item">
      <label class="category_label">お気に入り</label>
      <input id="category" type="radio" name="category_item">
      <labe class="category_label">カテゴリ別</labe>
    </div>
  </header>
  <div id="detail_body">
    <div class="body_two">
      <div class="body_left">
        <img>
      </div>
      <div class="body_right">
        <p class="detail_name">{{ $product->name }}</p>
        <p class="detail_price">
          <span class="price_color">¥{{ number_format($product->price) }}</span></p>
        <div class="price_bottom">
          <div class="precautions">
            <p class="danger">注意事項</p>
            <p>発送にはご注文からご到着まで最長で1週間かかります。
            <p>お住いの地域によっては、発送からで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
          </div>
          <div calss="">
            <a class="">購入に進む</a>
          </div>
        </div>
      </div>
    </div>
  </diV>
</div>
</body>
</html>