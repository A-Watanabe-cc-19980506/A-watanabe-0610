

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
        <a href="{{ route('user')}}">
          <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像">
        </a>
    </div>
    <div class="center-section"></div>
    <div class="end-section">
      <ul class="header_ul">
        @guest
          <li class="header_li"><a class="li_a" href="{{route('info')}}">お知らせ</a></li>
          <li class="header_li"><a class="li_a" href="{{route('login')}}">ログイン</a></li>
          <li class="header_li"><a class="li_a" href="{{route('register.form')}}">会員登録</a></li>
        @endguest

        @auth
          <!-- 管理ユーザー1 -->
          @if(Auth::user()->role === 1)
            <li class="header_li"><a class="li_a" href="{{route('info')}}">お知らせ</a></li>
            <li class="header_li"><a class="li_a" href="{{route('admin.index')}}">管理画面</a></li>
            <form method="post" action="{{route('logout')}}">
              @csrf
              <button type="submit" class="li_a" href="background:none;border:none;cursor:pointer;">
                ログアウト
              </button>
            </form>

          @else
            <!-- 一般ユーザー -->
            <li class="header_li"><a class="li_a" href="{{route('info')}}">お知らせ</a></li>
            <form method="post" action="{{route('logout')}}">
              @csrf
              <button type="submit" class="li_a" style="background:none;border:none;cursor:pointer;">
                ログアウト
              </button>
            </form>
          @endif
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
