<html>
  <head>
    <title>{{$product->name}}</title>
    <link rel="stylesheet" href="{{ asset('css/work.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
    <header class="detail_header">
      <div class="detail_header_top">
        <a href="{{ route('work.index') }}" class="detail_title" >NoName</a>
        <nav>
          <ul class="detail_header_lists">
            @if (isset($user) && $user->role == 0)
              <li class="header_list"><a href="{{ route('notification.list') }}" class="header_list_link" class="header_list_link">お知らせ</a></li>
              <li class="header_list">
                <form action="{{ route('auth.logout') }}" method="POST">
                  @csrf
                  <button class="header_list_link">ログアウト</button>
                </form>
              </li>
            @elseif (isset($user) && $user->role == 1)
              <li class="header_list"><a href="{{ route('notification.list') }}" class="header_list_link" class="header_list_link">お知らせ</a></li>
              <li class="header_list"><a href="{{ route('admin.index') }}" class="header_list_link">管理画面</a></li>
              <li class="header_list">
                <form action="{{ route('auth.logout') }}" method="POST">
                  @csrf
                  <button class="header_list_link">ログアウト</button>
                </form>
              </li>
            @else
              <li class="header_list"><a href="{{ route('notification.list') }}" class="header_list_link" class="header_list_link">お知らせ</a></li>
              <li class="header_list"><a href="{{ route('auth.login') }}" class="header_list_link">ログイン</a></li>
              <li class="header_list"><a href="{{ route('register.sign_up') }}" class="header_list_link">会員登録</a></li>
            @endif
          </ul>
        </nav>
      </div>
    </header>
    <div class="detail_container">
      <div class="detail_left">
        <div class="detail_image">
         <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="detail_img">
        </div>
      </div>
      <div class="detail_right">
        <div class="detail_contents_area">
          <p class="detail_product_name">テスト</p>
          @if(isset($user))
          <p id="favorite" data-product-id="{{ $product->id }}" class="favorite {{ $user->favorites->contains($product->id) ? 'liked' : '' }}">
          ♡
          </p>
          @endif
          <p><span class="detail_product_price">¥{{ number_format($product->price) }}</span>(税込)</p>
          <div class="detail_text">
            <p><strong>注意事項</strong></p>
            <p>発送にはご注文から最長で1週間かかります。</p>
            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
            <a href="#" class="submit_btn" id="detail_submit">購入に進む</a>
          </div>
        </div>
      </div>
    </div>
    <script>
      const isLoggedIn = {{ isset($user) ? 'true' : 'false' }};
    </script>
    <script src="{{ asset('js/detail_submit.js') }}"></script>
    <script src="{{ asset('js/favorite.js') }}"></script>
  </body>
</html>