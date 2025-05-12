<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="header">
        <div class="header_list">
            <div class="top_left">
                <a href="/user">
                    <img src="{{ asset('img/category/td_img.jpg') }}" alt="ロゴ画像" class="td">
                </a>
            </div>
            <div class="top_center"></div>
            <div class="top_right">
                <ul class="header_ul">
                    <li class="li_left">
                        <a class="header_li" href="{{ route('news') }}">お知らせ</a>
                    </li>
                    <li>
                        <a class="header_li" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="logout">ログアウト</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        <div class="tab">
            <input id="list" class="input" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" class="input" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" class="input" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div class="container">
        <div class="list_content">
            @foreach ($data as $val)
                @if($loop->index % 3 === 0)
                    <div class="div_parent">
                @endif
                    <div class="div_child">
                        <a class="product_detail" href="{{ route('u_product_detail', ($val->id)) }}">
                            <div class="product_side">
                                <div class="product_list">
                                    <img src="{{ Storage::url($val->image_path) }}" class="product_img">
                                </div>
                                <div class="product_title">
                                    <span>{{ $val->name }}</span>
                                    &nbsp;&nbsp;
                                    <span>¥{{ number_format($val->price) }}</span>
                                </div>
                            </div>
                        </a>
                        @if($loop->index % 3 === 2)
                            </div>
                        @endif
                    @if(count($data) % 3 !== 2)
                        </div>
                    @endif
            @endforeach
        </div>
    </div>
</body>

</html>