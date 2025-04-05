@php
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

//認証ユーザー情報を取得
$user = Auth::user();

//商品を全て取得
$products = Product::all();

//ユーザーが認証済みの場合、お気に入り登録済み商品を取得
if($user){
    $favProducts = Product::where('favorites.user_id', $user->id)
    ->join('favorites', 'products.id', '=', 'favorites.product_id')
    ->get();
}

//カテゴリを全て取得
$categories = Category::all();

@endphp

<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        {{-- グローバルメニュー --}}
        @include('shared.g-menu', ['style' => ''])
        {{-- タブ項目 --}}
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div id="container">
        <!-- 一覧タブ -->
        <div id="list_content">

            {{-- 商品情報を一覧表示 --}}
            @foreach ($products as $product)

                {{-- 横一行の始まり triple_div_parentクラス開始タグ --}}
                @if($loop->index%3 == 0)
                    <div class="triple_div_parent">
                @endif

                {{-- 横一行の中身 商品表示 componentsを使用してtriple_div_childを表示 --}}
                <x-top-product-list-item :id="$product->id" :name="$product->name" :imagePath="$product->image_path"
                    :price="$product->getTaxedPriceAttribute()" />

                {{-- 横一行の終わり triple_div_parentクラス終了タグ--}}
                @if($loop->index%3 == 2 || $loop->last)
                    </div>
                @endif

            @endforeach

        </div>

        <!-- お気に入り -->
        <div id="favorite_content">

            @if($user)
            {{-- 認証済ユーザー --}}

                @if($favProducts->first())
                {{-- お気に入り登録している商品がある場合 --}}

                    {{-- お気に入り商品情報を一覧表示 --}}
                    @foreach ($favProducts as $favProduct)

                        {{-- 横一行の始まり triple_div_parentクラス開始タグ --}}
                        @if($loop->index%3 == 0)
                            <div class="triple_div_parent">
                        @endif

                        {{-- 横一行の中身 お気に入り商品表示 componentsを使用してtriple_div_childテンプレートを表示 --}}
                        <x-top-product-fav-list-item :productId="$favProduct->product_id" :name="$favProduct->name"
                            :imagePath="$favProduct->image_path" :price="$favProduct->getTaxedPriceAttribute()" />

                        {{-- 横一行の終わり triple_div_parentクラス終了タグ--}}
                        @if($loop->index%3 == 2 || $loop->last)
                            </div>
                        @endif

                    @endforeach
                
                @else
                {{-- お気に入り登録している商品がない場合 --}}
                    お気に入り登録されている商品はありません。
                
                @endif
                    
            @else
            {{-- 未認証ユーザー --}}
                お気に入り機能はログインするとご利用できます。
            @endif
        </div>

        <!-- カテゴリ -->
        <div id="category_content">

            {{-- カテゴリー情報を一覧表示 --}}
            @foreach($categories as $category)

                {{-- 横一行の始まり triple_div_parentクラス開始タグ --}}
                @if($loop->index%3 == 0)
                    <div class="triple_div_parent">
                @endif

                {{-- 横一行の中身 カテゴリ表示 componentsを使用してtriple_div_childテンプレートを表示 --}}
                <x-top-product-cat-list-item :id="$category->id" :category="$category->category"
                    :imagePath="$category->category_img_path" />

                {{-- 横一行の終わり triple_div_parentクラス終了タグ--}}
                @if($loop->index%3 == 2 || $loop->last)
                    </div>
                @endif

            @endforeach
        </div>

    </div>
    <script type="text/javascript" src="{{ asset('/js/top.js') }}"></script>
</body>

</html>
