<header class="top_area">
<?php use App\Models\User;?>
    <div class="header_list">
        <div class="start-section">
        <a href="{{ route('index')}}"><img src="{{asset('/img/category/No_Name.png')}}" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li"><a class="li_a" href="{{route('notifications.index')}}">お知らせ</a></li>
                <?php if (Auth::check()) { ?>
                    <form  class="li_a" action="{{ route('logout') }}" method="post" style="margin-top:1rem">
                        @csrf
                        <label for="logout">ログアウト</label>
                        <input type="submit" id="logout" hidden>
                    </form>
                <?}else{?>
                    <div class="login">
                        <a class="li_a" href="{{route('login')}}">ログイン</a>
                    </div>
                <?}?>
                <li class="header_li">
                    <a class="li_a" href="{{route('register')}}">
                        <?php
                        if (Auth::user() != NULL && Auth::user()->role == User::ADMIN) { ?>
                            <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
                        </form>
                        <?}?>
                        <?php
                        switch (Auth::user()) {
                            case User::ADMIN:?>
                                <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
                        <?  case User::GUEST:?>
                                <a class="li_a" href="{{route('register')}}">会員登録</a>
                        <?}?>
                    </a>
                </li>
            </ul>  
        </div>
    </div>
    <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
    </div>
</header>