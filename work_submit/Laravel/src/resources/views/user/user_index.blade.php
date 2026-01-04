<!DOCTYPE html>
<html lang="ja">
    <body>
        <header class="top_area">
        <div class="header_list">
            <div class="start-section">
            <a href=""><img src="" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
                    <li class="header_li">
                        <form id="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                        </form>
                        <a href="#" class="li_a" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            ログアウト
                        </a>
                        
                    </li>
                </ul>  
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked="">
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
        </header>
        
        <script type="text/javascript" src="s"></script>
    
    </body>
</html>