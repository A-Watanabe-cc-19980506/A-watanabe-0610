<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>No Name</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/top.css?v=20250918') }}">
  </head>
  <body>
    <header class="top_area">
      <div class="header_list">
        <div class="start-section">
          <a href="{{ route('dashboard') }}" class="brand_name">No Name</a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="{{ route('dashboard') }}">お知らせ</a></li>
            @guest
            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
            @else
            @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN)
            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            @endif
            <li class="header_li">
              <a class="li_a" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">ログアウト</a>
            </li>
            @endguest
          </ul>
          @auth
          <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
            @csrf
          </form>
          @endauth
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
      <div id="list_content">
        @php $chunks = isset($products) && count($products) ? $products->chunk(3) : collect(); @endphp
        @forelse($chunks as $row)
        <div class="triple_div_parent">
          @foreach($row as $p)
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_list_div">
                <div class="product_upper">
                  @if(!empty($p->image_path))
                  <img src="{{ asset('storage/'.$p->image_path) }}" alt="{{ $p->name }}" class="product_img">
                  @else
                  <div class="img_space"></div>
                  @endif
                </div>
                <div class="product_bottom">
                  <span class="product_name">{{ $p->name }}</span>&nbsp;&nbsp;
                  <span class="product_price">¥{{ number_format($p->price) }}</span>
                </div>
              </div>
            </a>
          </div>
          @endforeach
        </div>
        @empty
        <div class="triple_div_parent">
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_list_div">
                <div class="product_upper"><div class="img_space"></div></div>
                <div class="product_bottom"><span class="product_name">商品名</span>&nbsp;&nbsp;<span class="product_price">¥0</span></div>
              </div>
            </a>
          </div>
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_list_div">
                <div class="product_upper"><div class="img_space"></div></div>
                <div class="product_bottom"><span class="product_name">商品名</span>&nbsp;&nbsp;<span class="product_price">¥0</span></div>
              </div>
            </a>
          </div>
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_list_div">
                <div class="product_upper"><div class="img_space"></div></div>
                <div class="product_bottom"><span class="product_name">商品名</span>&nbsp;&nbsp;<span class="product_price">¥0</span></div>
              </div>
            </a>
          </div>
        </div>
        @endforelse
      </div>
      <div id="favorite_content">お気に入り機能はログインするとご利用できます。</div>
      <div id="category_content">
        <div class="triple_div_parent">
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_upper">
                <div class="img_space"></div>
                <img src="{{ asset('img/category/fashion.jpg') }}" class="product_img" alt="ファッション">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom"><div class="img_space"></div><span>ファッション</span>&nbsp;&nbsp;<div class="img_space"></div></div>
            </a>
          </div>
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_upper">
                <div class="img_space"></div>
                <img src="{{ asset('img/category/toys.jpg') }}" class="product_img" alt="ホビー">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom"><div class="img_space"></div><span>ホビー</span>&nbsp;&nbsp;<div class="img_space"></div></div>
            </a>
          </div>
          <div class="triple_div_child">
            <a class="product_link" href="#">
              <div class="product_upper">
                <div class="img_space"></div>
                <img src="{{ asset('img/category/books.jpg') }}" class="product_img" alt="書籍">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom"><div class="img_space"></div><span>書籍</span>&nbsp;&nbsp;<div class="img_space"></div></div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
