<html>
<head>
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  <meta>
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
        <ul class="top_3">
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
  <body>
    <div id="body_content">
      <h1 class=big_category_name>{{ $category->category }}</h1>
        <div class="three_content">
        @foreach($products as $product)
          <div class="frame_btn">
            <a class="select_btn" href="{{ route('product.show', $product->id) }}">
              <div class="frame_content">
                <div class="content">
                  <img src="{{ asset($product->image_path) }}" class="photo">
                </div>
                <div class="content_buttom">
                  <span class="product_name">{{ $product->name }}</span>
                  <span class>¥{{ number_format($product->price_with_tax) }}</span>
                </div>
              </div>
            </a>
          </div>
        @endforeach
        </div>
      </div>
    </div>
  </body>
</html>
