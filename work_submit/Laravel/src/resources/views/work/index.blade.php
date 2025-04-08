<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/work.css') }}">
  </head>
  <body>
    <header>
      <div class="header_top">
        <a href="{{ route('work.index') }}" class="title" >NoName</a>
        <nav>
          <ul class="header_lists">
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
      <div class="header_bottoms">
        <div id="index_title" class="bottom_index underline">一覧</div>
        <div id="index_fav" class="bottom_fav">お気に入り</div>
        <div id="index_category" class="bottom_category">カテゴリ別</div>
      </div>
    </header>
    <div class="product_container">
      <div id="list_product" class="product_list">
        @foreach($products as $product)
          <div class="products_parent">
            <div class="product_child">
              <a href="{{route('work.detail', $product->id)}} "class="product_link">
              <div class="product_area">
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
              </div>
              <div class="product_contents">
                <div class="product_name">{{ $product->name }}</div>
                <div>¥{{ number_format($product->price) }}</div>
              </div>
            </a>
            </div>
          </div>
        @endforeach
      </div>
      <div id="list_favorite" class="favorite_list" style="display:none;">
      @if (isset($user))
      @if($favorites-> count() > 0)
        @foreach($favorites as $product)
        <div class="favorite_parent">
          <a href="{{route('work.detail', $product->id)}} "class="favorite_product_link">
            <div class="favorite_product_area">
              <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="favorite_product_div">
            </div>
            <div class="favorite_product_contents">
              <div class="product_name">{{ $product->name }}</div>
              <div>¥{{ number_format($product->price) }}</div>
            </div>
          </a>
        </div>
        @endforeach
        @else
        <br>
        <p class="fav_content">お気に入りされている商品はありません。</p>
        @endif
        @else
        <br>
        <p class="fav_content">お気に入り機能はログインすると使用できます。</p>
        @endif
      </div>
      <div id="list_category" class="category_lists" style="display:none;">
      @foreach($categories as $category)
  <a href="{{ route('work.category', ['id' => $category->id]) }}" class="category_link">
    <div class="category_list_background">
      <img src="{{ asset('img/category/' . $category->category_img_path) }}" alt="{{ $category->category }}" class="category_img">
      <span class="category_name">{{ $category->category }}</span>
    </div>
  </a>
@endforeach
      </div>
    </div>
    <script src="{{ asset('js/work_index.js') }}"></script>
  </body>
</html>
