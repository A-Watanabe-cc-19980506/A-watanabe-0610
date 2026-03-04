<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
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
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        <p class="compact">{{ $product->name }}</p>
                    </td>
                    <td>{{ $product->category->category }}</td>
                    <td>{{ $product->price }}</td>
                    <td><a href="{{ route('admin.product.show', $product->id) }}">詳細</a></td>
                    <td>
                        <form class="delete-form" action="{{ route('admin.product.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="delete-link" type="submit"
                                onclick="if(confirm('削除しますか？')){ alert('削除しました'); } else { alert('キャンセルしました'); }">
                                削除
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.index')}}">戻る</a>

</body>

</html>