<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <table class="product_table">
        <tbody>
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
                    <td>{{ $product->name }}</td>
                    <td>{{$product->getCategoryAttribute()}}</td>
                    <td>{{ $product->price }}</td>
                    <td><a href="{{ Route('admin.products.show', $product->id) }}">詳細</a></td>
                    <td><a href="#"
                            onclick="document.getElementById('delete-form-{{ $product->id }}').submit(); return confirm('削除しますか?')">削除</a>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ Route('admin.index') }}">戻る</a>
    <form method="POST" id="delete-form-{{ $product->id }}" action="{{ route('admin.products.destroy', $product->id) }}">
        @csrf
        @method('DELETE')
    </form>
</body>

</html>