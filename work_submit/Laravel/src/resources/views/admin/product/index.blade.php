<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <title>商品一覧</title>
</head>

<body>
    <table class="product_table">
        <tr>
            <th>商品id</th>
            <th>商品名</th>
            <th>カテゴリ</th>
            <th>価格</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ Str::limit($product->name, 39, '…') }}</td>
                <td>{{ $product->category }}</td>
                <td>{{ $product->price }}</td>
                <td><a href="{{ route('admin.showProductDetail', $product->id) }}">詳細</a></td>
                <td><a href="{{ route('admin.productDelete', $product->id) }}" onclick="return confirm('削除しますか?')">削除</a>
                </td>
            </tr>
        @endforeach
    </table>
    <a href="{{ route('admin.showIndex') }}">戻る</a>
</body>

</html>
