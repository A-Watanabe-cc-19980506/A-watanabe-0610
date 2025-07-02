<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <mate>
  </head>
  <body>
    <header class="header">
      <div class="top_area">
        <div class="office_name">
          <a href="{{ route('mypage') }}">
          No Name
          </a>
        </div>
        <div class="center_area">
        </div>
        <div class="light_area">
          <ul class="top_3">
            <li class="top_li">
              <a href="">お知らせ</a>
            </li>
            <li class="top_li">
              <form method="POST" id="logout" action="{{ route('logout') }}" >
                @csrf
                  <button type="submit">
                  ログアウト
                  </button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>
  </body>
</html>