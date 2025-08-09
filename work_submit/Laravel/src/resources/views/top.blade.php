<html>
<head>
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  <meta>
</head>
<body>
  <header class="header">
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
    <div class="category_3">
      <input id="list" type="radio" name="category_item" value="list" checked>
      <label class="category_label" for="list">一覧</label>
      <input id="favorite" type="radio" name="category_item" value="favorite">
      <label class="category_label" for="favorite">お気に入り</label>
      <input id="category" type="radio" name="category_item" value="category">
      <label class="category_label" for="category">カテゴリ別</label>
    </div>
  </header>
  <body>
    <div id="body_content">
      <div id="list_page" class="inbody_content">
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

    <div class="body_content">
      <div id="favorite_page" class="inbody_content">
        @if(!Auth::check())
        <p class="not_login">お気に入り機能はログインするとご利用できます。</p>
        @else
        @if($favorites->isEmpty())
        <p class="not_login">お気に入り登録されている商品はありません。</p>
        @else
        <div class="three_content">
        @foreach($favorites as $product)
          <div class="frame_btn_favorite">
            <a class="select_btn" href="{{ route('product.show', $product->id) }}">
              <div>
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
        @endif
        @endif
      </div>
    </div>

    <div class="body_content">
      <div id="category_page" class="inbody_content">
        <div class="three_content">

          @php
          $images = [
          'ファッション' => 'fashion.jpg',
          'ホビー' => 'toys.jpg',
          '書籍' => 'books.jpg',
          ];
          @endphp

          @foreach($categories as $category)
          @php
          $img = $images[$category->category] ?? 'default.jpg';
          @endphp
          <div class="category_frame_btn">
            <a href="{{ route('category.show', ['id' => $category->id]) }}">
              <div>
                <div class="category_content">
                  <img src="{{ asset('img/category/' . $img) }}" class="photo">
                </div>
                <div class="content_buttom">
                  <span class="category_buttom">{{ $category->category }}</span>
                </div>
              </div>
            </a>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('input[name="category_item"]').forEach((radio) => {
        radio.addEventListener('change', () => {
          const selected = radio.value;
          // 全部非表示にする
          document.querySelectorAll('.inbody_content').forEach(el => el.style.display = 'none');

          // 選ばれた項目だけ表示する
          const targetId = `${selected}_page`;
          const target = document.getElementById(targetId);
          if (target) target.style.display = 'block';
        });
      });
    });
    </script>
  </body>
</html>