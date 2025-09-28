{{-- resources/views/partials/header.blade.php --}}
<div class="header_list">
  <div class="start-section"><a href="{{ route('dashboard') }}" class="brand_name">No Name</a></div>
  <div class="center-section"></div>
  <div class="end-section">
    <ul class="header_ul">
      <li class="header_li"><a class="li_a" href="{{ route('front.notices.index') }}">お知らせ</a></li>
      @guest
        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
        <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
      @else
        @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN)
          <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
        @endif
        <li class="header_li">
          <form id="logout-form" method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="li_a">ログアウト</button></form>
        </li>
      @endguest
    </ul>
  </div>
</div>
