<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>No Name</title>
  <link rel="stylesheet" href="{{asset('/css/top_form.css')}}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <header class="top_area">
    <div class="header_list">
      <div class="start_section">
        <a href="{{ route('top')}}">
          <img src="{{asset('/img/category/logo.png')}}" alt="ロゴ" class="logo">
        </a>
      </div>
      <div class="center_section"></div>
      <div class="end_section">
        <ul class="header_ul">
          <li class="header_li"><a href="">お知らせ</a></li>
          @if(Auth::check())
          @if(Auth::user()->role === 1)
        <li class="header_li"><a href="{{ route('admin.index') }}">管理画面</a></li>
        @endif
          <li class="header_li"><a href="{{ route('logout')}}">ログアウト</a></li>
      @else
        <li class="header_li"><a href="{{ route('login')}}">ログイン</a></li>
        <li class="header_li"><a href="{{ route('register')}}">会員登録</a></li>
      @endif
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
</body>