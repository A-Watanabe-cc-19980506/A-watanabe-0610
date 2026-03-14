<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('/css/user.css') }}">
</head>

<body>
  <header class="top_area">
    <div class="header_list">
      <div class="logo">
        <a href="{{ route('top')}}">
          <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像">
        </a>
    </div>
    <div class="center-section"></div>
    <div class="end-section">
      <ul class="header_ul">
        @guest
          <li class="header_li"><a class="li_a" href="{{route('index')}}">お知らせ</a></li>
          <li class="header_li"><a class="li_a" href="{{route('login')}}">ログイン</a></li>
          <li class="header_li"><a class="li_a" href="{{route('register.form')}}">会員登録</a></li>
        @endguest

        @auth
          <li class="header_li"><a class="li_a" href="{{route('index')}}">お知らせ</a></li>
          <form method="post" action="{{route('logout')}}">
            @csrf
            <button type="submit" class="li_a" style="background:none;border:none;cursor:pointer;">
              ログアウト
            </button>
          </form>
        @endauth
      </ul>
    </div>
  </div>


  <div class="tab_list">
    <input id="list" type="radio" name="tab_item" checked>
    <label class="tab_label" for="list">一覧</label>

    <input id="favorite" type="radio" name="tab_item">
    <label class="tab_label" for="favorite">お気に入り</label>

    <input id="category" type="radio" name="tab_item">
    <label class="tab_label" for="category">カテゴリ別</label>
  </div>
  </header>
</body>
</html>