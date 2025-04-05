@php

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

//認証ユーザー情報を取得
$user = Auth::user();

//対象カテゴリの商品情報を取得
$catProducts = Product::where('category_id', $category->id)->get();

@endphp


<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area" style="height: 3rem;">
        {{-- グローバルメニュー --}}
        @include('shared.g-menu', ['style' => 'padding-top: 8px;'])
    </header>
    <div id="container">
        <h1 style="text-align:center;">{{ $category->category }}</h1>

        {{-- カテゴリ別商品情報を取得 --}}
        @foreach ($catProducts as $catProduct)

            {{-- 横一行の始まり triple_div_parentクラス開始タグ --}}
            @if($loop->index%3 == 0)
                <div class="triple_div_parent">
            @endif

            {{-- 横一行の中身 カテゴリ別商品を表示 componentsを使用してtriple_div_childテンプレートを表示 --}}
            <x-category-product-list-item :id="$catProduct->id" :name="$catProduct->name"
                :imagePath="$catProduct->image_path" :price="$catProduct->getTaxedPriceAttribute()" />

            {{-- 横一行の終わり triple_div_parentクラス終了タグ--}}
            @if($loop->index%3 == 2 || $loop->last)
                </div>
            @endif

        @endforeach

    </div>
</body>

</html>
