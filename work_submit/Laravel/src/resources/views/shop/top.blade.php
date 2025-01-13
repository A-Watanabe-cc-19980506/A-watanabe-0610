<html>
  <head>
    <title>No Name work</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
  </head>
  <body>
    <header class="main-header">
      <div class="main-header__actions">
        <div class="main-header__logo">
          <a href="{{ route('top') }}">
            <img src="{{ asset('img/logo.png') }}" class="main-header__logo-image" alt="ロゴ画像">
          </a>
        </div>
        <div class="main-header__user-actions">
          <div class="main-header__user-action">
            <a href="#" class="main-header__link">お知らせ</a>
          </div>
          @auth
            @if(auth()->user()->isAdmin())
              <div class="main-header__user-action">
                <a href="{{ route('admin.index') }}" class="main-header__link">管理画面</a>
              </div>
            @endif
            <form class="main-header__user-action" method="POST" action="{{ route('auth.logout') }}">
              @csrf
              <button type="submit">ログアウト</button>
            </form>
          @endauth
          @guest
            <div class="main-header__user-action">
              <a href="{{ route('auth.login') }}" class="main-header__link">ログイン</a>
            </div>
            <div class="main-header__user-action">
              <a href="{{ route('auth.signup') }}" class="main-header__link">会員登録</a>
            </div>
          @endguest
        </div>
      </div>
      <div class="main-header__tabs">

      </div>
    </header>
    <h1>トップ画面</h1>
    @auth
      <p>認証済みのユーザー専用のメッセージです。</p>
    @endauth
    @guest
      <p>ゲスト向けのメッセージです。</p>
    @endguest
    
  </body>
</html>