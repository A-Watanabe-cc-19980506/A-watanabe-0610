<html>
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <table class="product_table">
        <thead>
            <tr>
                <th id="product_id">商品id</th>
                <th id="product_name">商品名</th>
                <th id="product_category">カテゴリ</th>
                <th id="product_price">価格</th>
                <th id="product_detail">詳細</th>
                <th id="product_delete">削除</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>
                    @switch ($product->category_id)
                        @case(1)
                            ファッション
                            @break
                        @case(2)
                            ホビー
                            @break
                        @case(3)
                            書籍
                            @break
                        @default
                            その他
                    @endswitch
                </td>
                <td>{{ $product->price }}</td>
                <td><a href="{{route('admin.product.edit', $product->id) }}">詳細</a></td>
                <td id="delete_td">
                    <form class="delete_form" method="post" action="{{ route('admin.product.destroy', $product->id) }} id="delete_form">
                        <input type="hidden" name="id" value="{{ $product->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete_button" onclick="return confirm('本当に削除しますか？')">削除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div>
        <a id="back_button" href="{{ route('admin.index') }}">戻る</a>
    </div>
</body>
</html>