<html>

<head>
  <title>トップ</title>
  <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>

<body>
  <header class="header">
    <div class="header-bar">
      <div class="left">
        <a class="title">
          No Name
        </a>
      </div>
      <div class="right">
        <div class="end-list">
          <div class="end-link"><a class="end-link-item">お知らせ</a></div>
          @auth
          <div class="end-link">
            <form action="{{ route('login.signout') }}" method="POST">
              @csrf
              <button class="end-link-item" type="submit">ログアウト</button>
            </form>
          </div>
          @else
          <div class="end-link"><a class="end-link-item" href="{{ route('login.signin') }}">ログイン</a></div>
          <div class="end-link"><a class="end-link-item" href="{{ route('login.signup') }}">会員登録</a></div>
          @endauth
        </div>
      </div>
    </div>
  </header>
  <div>
    <div class="tab-bar">
      <input id="tab-1" type="radio" name="tab-item" checked>
      <label class="tab-item" for="tab-1">一覧</label>
      <input id="tab-2" type="radio" name="tab-item">
      <label class="tab-item" for="tab-2">お気に入り</label>
      <input id="tab-3" type="radio" name="tab-item">
      <label class="tab-item" for="tab-3">カテゴリ別</label>
    </div>
  </div>

  <div id="main-container">
    <!-- 一覧 -->
    <div id="tab-1-container">
      ichiran
      </div>
    </div>
    <!-- お気に入り -->
    <div id="tab-2-container">
      お気に入り機能はログインするとご利用できます。
    </div>
    <!-- カテゴリ -->
    <div id="tab-3-container">
      kategori
    </div>
  </div>
  <script type="text/javascript" src="{{ asset('js/top.js') }}"></script>
</body>

</html>