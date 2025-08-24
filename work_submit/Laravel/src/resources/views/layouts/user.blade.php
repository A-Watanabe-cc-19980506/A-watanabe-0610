<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel App')</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    @stack('styles')
    @yield('head')
</head>
<body>
<header class="top_area">
  <div class="header_list">
    <div class="start-section">
      <a href="{{ route('user.dashboard') }}">
        <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
      </a>
    </div>
    <div class="center-section"></div>
    <div class="end-section">
      <ul class="header_ul">
        <li class="header_li"><a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a></li>

        @guest
            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('register.form') }}">会員登録</a></li>
        @else
            @if (Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            @endif
            <li class="header_li">
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="li_a" style="background:none;border:none;cursor:pointer;">ログアウト</button>
                </form>
            </li>
        @endguest
      </ul>
    </div>
  </div>
  @if (request()->routeIs('user.dashboard'))
  <div class="products_tub_list" id="dashboard-tabs">
    <input id="tab-list" type="radio" name="tab_item" checked>
    <label class="tab_label"
           for="tab-list"
           data-target="#list_content"
           data-url="{{ route('ajax.products') }}">
      一覧
    </label>
    <input id="tab-fav" type="radio" name="tab_item">
    <label class="tab_label"
           for="tab-fav"
           data-target="#favorite_content"
           data-url="{{ route('ajax.favorites') }}">
      お気に入り
    </label>
    <input id="tab-cat" type="radio" name="tab_item">
    <label class="tab_label"
           for="tab-cat"
           data-target="#category_content"
           data-url="{{ route('ajax.categories') }}">
      カテゴリ別
    </label>
  </div>
@endif
</header>

@yield('content')
@yield('script')

</body>
</html>
