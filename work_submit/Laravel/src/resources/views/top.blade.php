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
          <a href="{{ route('top') }}">
          No Name
          </a>
        </div>
        <div class="center_area">
        </div>
        <div class="light_area">
          <ul class="top_3">
            <li class="top_li li_1">
              <a class="li_3" href="">お知らせ</a>
            </li>
            <li class="top_li">
              <a class="li_3" href="{{ route('login') }}">ログイン</a>
            </li>
            <li class="top_li">
              <a class="li_3" href="{{ route('register') }}">会員登録</a>
            </li>
          </ul>
        </div>
      </div>
    </header>
  </body>
</html>