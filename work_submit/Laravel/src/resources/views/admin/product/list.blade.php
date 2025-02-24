<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin/product/admin_product_list.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <table class="table">
        <tr>
            <th>商品id</th>
            <th>商品名</th>
            <th>カテゴリ</th>
            <th>価格</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>
        <!-- 登録した商品の内容を一覧で表示 -->
        @foreach ($products as $product)
        <tr>
            <td>{{ $product['id']}}</td>
            <td>{{ Str::limit($product['name'], 38, '…') }}</td>
            <td>{{ $product['category']}}</td>
            <td>{{ $product['price']}}</td>
            <td><a href="{{ route('admin.product.detail', $product['id'])}}">詳細</a></td>
            <td>
                <form action="{{ route('admin.product.destroy', $product['id']) }}" method="POST"
                    onsubmit="return confirm('削除しますか?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-button">削除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    <a href="{{route('admin.index')}}">戻る</a>
</body>

</html>