<html>
  <head>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  <header class="detail_header">
    <div class="top_area">
      <div class="office_name">
        <a href="{{ route('top') }}" class="logo">
          No Name
        </a>
      </div>
      <div class="center_area">
      </div>
      <div class="light_area">
        <ul class="detail_top_3">
          @auth
          <li class="top_li">
            <a href="{{ route('notification.list') }}" class="li_3">お知らせ</a>
          </li>
          <!-- 管理者の時 -->
          @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
          <li class="top_li">
            <a href="{{ route('admin.index') }}" class="li_3">管理画面</a>
          </li>
          @endif
          <li class="top_li">
            <form method="POST" id="logout" action="{{ route('logout') }}">
            @csrf
              <button type="submit" class="logout_button">ログアウト
              </button>
            </form>
          </li>
          @endauth

          @guest
          <li class="top_li li_1">
            <a class="li_3" href="{{ route('notification.list') }}">お知らせ</a>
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
  </header>

  <div id="detail_body">
    <div class="body_two">
      <div class="body_left">
        <img src="{{ asset($product->image_path) }}" class="detail_photo">
      </div>
      <div class="body_right">
        <p class="detail_name">{{ $product->name }}</p>
        @if(Auth::check())
        @php
        $onFavorite = Auth::user()->favorites->contains($product->id);
        @endphp
        <span class="favorite_btn {{ $onFavorite ? 'on_favorite' : '' }}" data-product-id="{{ $product->id }}">♡</span>
        @endif
        <p class="detail_price">
          <span class="price_color">¥{{ number_format($product->price_with_tax) }}</span>(税込)</p>
        <div class="price_bottom">
            <strong>注意事項</strong>
            <p>発送にはご注文からご到着まで最長で1週間かかります。
            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
        </div>
        <div class="buy_btn">
          @if(Auth::check())
          <a href="#">購入に進む</a>
          @else
          <a href="javascript:void(0);" onclick="alert('購入するにはログインが必要です。')">購入に進む</a>
          @endif
        </div>
      </div>
    </div>
  </diV>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const token = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelectorAll('.favorite_btn').forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
          // 連打防止
        el.style.pointerEvents = 'none';

        const productId = el.getAttribute('data-product-id');
        const isFavorited = el.classList.contains('on_favorite');

        fetch(`/favorite/${productId}`, {
          method: isFavorited ? 'DELETE' : 'POST',
          headers: {
            'X-CSRF-TOKEN': token,
            'Content-Type': 'application/json',
          },
          credentials: 'same-origin',
          body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
          if (data.favorited) {
            el.classList.add('on_favorite'); // 登録状態
          } else {
            el.classList.remove('on_favorite');
          }
        })
        .finally(() => {
          // 1秒後に再度押せるように
          setTimeout(() => {
            el.style.pointerEvents = 'auto';
          }, 1000);
        });
      });
    });
  });
</script>
</body>
</html>