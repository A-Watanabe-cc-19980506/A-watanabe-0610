<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area">
      <div class="header_list">
        <div class="start-section">
          <a href=""><img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
            @can('admin')
            <li><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            <li><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
            @endcan
            @can('user')
            <li class="header_li"><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
            @endcan
            @guest
            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
            @endguest
          </ul>  
        </div>
      </div>
      <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked="">
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
      </div>
    </header>
    <div id="container">
      <!-- 一覧 -->
      <div id="list_content">
      </div>
      <!-- お気に入り -->
      <div id="favorite_content">
      </div>
      <!-- カテゴリ -->
      <div id="category_content">
        <div class="triple_div_parent">
          <div class="triple_div_child">
            <a class="product_link" href="">
              <div class="product_upper">
                <div class="img_space"></div>
                  <img src="{{ asset('img/fashion.jpg') }}" class="product_img" alt="ファッション">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                  <span>ファッション</span>&nbsp;&nbsp;
                <div class="img_space"></div>
              </div>
            </a>
          </div>
          <div class="triple_div_child">
            <a class="product_link" href="{{ asset('img/toys.jpg') }}" alt="ホビー">
              <div class="product_upper">
                <div class="img_space"></div>
                  <img src="" class="product_img">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                  <span>ホビー</span>&nbsp;&nbsp;
                <div class="img_space"></div>
              </div>
            </a>
          </div>
          <div class="triple_div_child">
            <a class="product_link" href="">
              <div class="product_upper">
                <div class="img_space"></div>
                  <img src="{{ asset('img/books.jpg') }}" class="product_img" alt="書籍">
                <div class="img_space"></div>
              </div>
              <div class="product_bottom">
                <div class="img_space"></div>
                  <span>書籍</span>&nbsp;&nbsp;
                <div class="img_space"></div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
    <script type="text/javascript" src="https://work.code-strategy.app/JS/laravel/top.js"></script>
  </body>
</html>