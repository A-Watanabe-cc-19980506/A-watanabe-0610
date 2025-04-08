<html>
  <head>
    <title>NoName</title>
    <link rel="stylesheet" href="{{ asset('css/work.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
  <header class="category_header">
      <div class="detail_header_top">
        <a href="{{ route('work.index') }}" class="detail_title" >NoName</a>
        <nav class="category_nav">
          <ul class="detail_header_lists">
            @if (isset($user) && $user->role == 0)
              <li class="header_list"><a href="{{ route('notification.list') }}" class="header_list_link">お知らせ</a></li>
              <li class="header_list">
                <form action="{{ route('auth.logout') }}" method="POST">
                  @csrf
                  <button class="header_list_link">ログアウト</button>
                </form>
              </li>
            @elseif (isset($user) && $user->role == 1)
              <li class="header_list"><a href="{{ route('notification.list') }}" class="header_list_link">お知らせ</a></li>
              <li class="header_list"><a href="{{ route('admin.index') }}" class="header_list_link">管理画面</a></li>
              <li class="header_list">
                <form action="{{ route('auth.logout') }}" method="POST">
                  @csrf
                  <button class="header_list_link">ログアウト</button>
                </form>
              </li>
            @else
              <li class="header_list"><a href="{{ route('notification.list') }}" class="header_list_link">お知らせ</a></li>
              <li class="header_list"><a href="{{ route('auth.login') }}" class="header_list_link">ログイン</a></li>
              <li class="header_list"><a href="{{ route('register.sign_up') }}" class="header_list_link">会員登録</a></li>
            @endif
          </ul>
        </nav>
      </div>
    </header>
    <div class="category_container">
      <div class="category_title">
        <h1>{{ $category->category}}</h1>
      </div>
      <div>
        <div class="category_product_list">
          @foreach($products as $product)
            <div class="category_parent">
              <a href="{{ route('work.detail', $product->id) }}" class="category_product_link">
                <div class="category_product_area">
                  <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="category_product_div">
                </div>
                <div class="category_product_contents">
                  <div class="product_name">{{ $product->name }}</div>
                  <div>¥{{ number_format($product->price) }}</div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </body>
</html>