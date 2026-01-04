<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('css/dashbord.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <header class="top_area">
    <div class="header_list">
      <div class="start-section">
        <a href="{{ url('/') }}">
          <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
        </a>
      </div>
      <div class="center-section"></div>
      <div class="end-section">
        <ul class="header_ul">
          <li class="header_li">
            <a class="li_a" href="#">お知らせ</a>
          </li>

          @auth
          @if(Auth::user()->isAdmin())
          <li class="header_li">
            <a class="li_a" href="{{ route('admin.dashboard') }}">管理画面</a>
          </li>
          @endif
          <li class="header_li">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="li_a" style="background:none;border:none;cursor:pointer;">ログアウト</button>
            </form>
          </li>
          @endauth
          
          @guest
          <li class="header_li">
            <a class="li_a" href="{{ route('login') }}">ログイン</a>
          </li>
          <li class="header_li">
            <a class="li_a" href="{{ route('register') }}">会員登録</a>
          </li>
          @endguest
        </ul>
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
      <p>ここに商品一覧が表示されます。</p>
    </div>
    <div id="favorite_content">
      <p>お気に入りの商品がここに表示されます。</p>
    </div>
    <div id="category_content">
      <p>カテゴリ別の商品がここに表示されます。</p>
    </div>
  </div>
</body>

</html>