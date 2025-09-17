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
                <td>{{ \Illuminate\Support\Str::limit($product->name, 30, '...') }}</td>
                <td>{{ $product->category->category }}</td>
                <td>{{ $product->price }}</td>
                <td><a href="{{ route('admin.products.edit', $product->id) }}">詳細</a></td>
                <td>
                    <a href="#"
                        onclick="if (confirm('削除しますか?')){document.getElementById('delete-form-{{ $product->id }}').submit();}">
                        削除
                    </a>
                    <form method="POST" id="delete-form-{{ $product->id }}"
                        action="{{ route('admin.products.destroy', $product->id) }}">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <div>
        <a href="{{ route('admin.index') }}">戻る</a>
    </div>
</body>

</html>
