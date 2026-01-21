<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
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
                <td class="ellipsis-one-line">{{ $product->name }}</td>
                <td>{{ optional($product->category)->category }}</td>
                <td>{{ $product->price }}</td>

                {{-- 詳細 --}}
                <td>
                    <a href="{{ route('admin.products.edit', $product->id) }}">詳細</a>
                </td>

                {{-- 削除 --}}
                <td>
                    <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="link" onclick="return confirm('削除しますか？')">削除</button>
                    </form>

                </td>
            </tr>
        @endforeach
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
</body>

</html>
