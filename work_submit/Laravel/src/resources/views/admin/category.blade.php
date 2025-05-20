<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="header" style="height: 3rem;">
        @include('admin.header')
    </header>
    <div class="container">
        @if($category_id == 1)
            <h1 style="text-align: center;">ファッション</h1>
        @elseif($category_id == 2)
            <h1 style="text-align: center;">ホビー</h1>
        @else($category_id == 3)
            <h1 style="text-align: center;">書籍</h1>
        @endif
        @if($product->isNotEmpty())
            @php
                $count = 0;
            @endphp
            @foreach ($product as $val)
                @if($count % 3 === 0)
                    <div class="div_parent">
                @endif
                        <div class="div_child">
                            <a class="product_detail" href="{{ route('product_detail', ($val->id)) }}">
                                <div class="product_side">
                                    <div class="product_list">
                                        <img src="{{ Storage::url($val->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_title">
                                        <span>{{ Str::limit($val->name, 7) }}</span>
                                        &nbsp;&nbsp;
                                        <span>¥{{ number_format(floor($val->price*1.1)) }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                @if($count % 3 === 2)
                    </div>
                @endif
                @php
                    $count++;
                @endphp
            @endforeach
                @if($count % 3 !== 2)
                    </div>
                @endif
        @else
            <div>登録されている商品はありません。</div>
        @endif
    </div>
</body>

</html>