<header class="main-header {{ isset($showTabs) && $showTabs ? 'has-tabs' : '' }}">
  <div class="main-header__actions">
    <div class="main-header__logo">
      <a href="{{ route('top') }}">
        <img src="{{ asset('img/logo.png') }}" class="main-header__logo-image" alt="ロゴ画像">
      </a>
    </div>
    <div class="main-header__user-actions">
      <div class="main-header__user-action">
        <a href="{{ route('notification.list') }}" class="main-header__link">お知らせ</a>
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
  @if(isset($showTabs) && $showTabs)
    <div class="main-header__tabs">
      <ul class="main-header__tab-buttons">
        <li class="main-header__tab-button active" data-tab="list">一覧</li>
        <li class="main-header__tab-button" data-tab="favorite">お気に入り</li>
        <li class="main-header__tab-button" data-tab="category">カテゴリ別</li>
      </ul>
    </div>
  @endif
</header>