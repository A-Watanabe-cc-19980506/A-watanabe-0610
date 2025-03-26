<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/work.css') }}">
  </head>
  <body>
    <header>
      <div class="header_top">
        <a href="#" class="title" >No name</a>
        <nav>
          <ul class="header_lists">
            @if (Auth::check())
              <li class="header_list"><a href="#" class="header_list_link">お知らせ</a></li>
              <li class="header_list">
                <form action="{{ route('work.logout') }}" method="POST">
                  @csrf
                  <button class="header_list_link">ログアウト</button>
                </form>
              </li>
            @else
              <li class="header_list"><a href="#" class="header_list_link">お知らせ</a></li>
              <li class="header_list"><a href="{{ route('register.sign_in') }}" class="header_list_link">ログイン</a></li>
              <li class="header_list"><a href="{{ route('register.sign_up') }}" class="header_list_link">会員登録</a></li>
            @endif
          </ul>
        </nav>
      </div>
      <div class="header_bottoms">
        <div>一覧</div>
        <div>お気に入り</div>
        <div>カテゴリ別</div>
      </div>
    </header>
    <div>
    </div>
  </body>
</html>