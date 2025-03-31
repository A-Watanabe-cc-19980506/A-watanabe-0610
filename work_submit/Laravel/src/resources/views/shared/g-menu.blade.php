{{-- グローバルメニューテンプレート --}}
<div class="header_list" style="{{ $style }}">
        <div class="start-section">
                <a href="/top"><img src="{{ asset('/img/logo.png') }}" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
                <ul class="header_ul">
                        @if($user)
                        {{-- 認証済ユーザー --}}
                                @if($user->role == 1)
                                {{-- 管理ユーザー --}}
                                        <li class="header_li"><a class="li_a" href="/notification">お知らせ</a></li>
                                        <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                                        <li class="header_li"><a class="li_a" href="/auth/logout">ログアウト</a></li>
                                @elseif($user->role == 0)
                                {{-- 一般ユーザー --}}
                                        <li class="header_li"><a class="li_a" href="/notification">お知らせ</a></li>
                                        <li class="header_li"><a class="li_a" href="/auth/logout">ログアウト</a></li>
                                @endif
                        @else
                        {{-- 未認証ユーザー --}}
                                <li class="header_li"><a class="li_a" href="/notification">お知らせ</a></li>
                                <li class="header_li"><a class="li_a" href="/auth/login">ログイン</a></li>
                                <li class="header_li"><a class="li_a" href="/auth/register">会員登録</a></li>
                        @endif
                </ul>
        </div>
</div>
