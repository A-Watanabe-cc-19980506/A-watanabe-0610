<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_common.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @php
        $nameLimit = 38; // 商品名の最大表示文字数
    @endphp

    <table class="product_table">
        <thead>
            <tr>
                <th>商品id</th>
                <th>商品名</th>
                <th>カテゴリ</th>
                <th>価格</th>
                <th>詳細</th>
                <th>削除</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($product->name, $nameLimit, '...') }}</td>
                    <td>{{ $product->category->category ?? '-' }}</td>
                    <td>{{ $product->price }}</td>
                    <td><a href="{{ route('admin.products.show', $product->id) }}">詳細</a></td>
                    <td>
                        <form method="post" action="{{ route('admin.products.destroy', $product->id) }}"
                            class="link_btn_form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link_btn" onclick="return confirm('削除しますか?')">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
</body>

</html>
