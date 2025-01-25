<html>
    <head>
        <title>商品一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <table class="product_table">
            <tr>
                <th><b>商品id</b></th>
                <th><b>商品名</b></th>
                <th><b>カテゴリ</b></th>
                <th><b>価格</b></th>
                <th><b>詳細</b></th>
                <th><b>削除</b></th>
            </tr>            
            @foreach($products as $product)
            <tr>
                <td>{{ $product['id'] }}</td>
                <td>{{ $product['name'] }}</td>
                <td>{{ $product['category'] }}</td>
                <td>{{ $product['price'] }}</td>
                <td>
                    <a href="{{ route('admin.product.detail', $product['id']) }}">詳細</a>
                </td>
                <td>
                    <a href="{{ route('admin.product.delete', $product['id']) }}" onclick="return confirm('削除しますか?')">削除</a>
                </td>
            </tr>
            @endforeach
        </table>
        <a href="{{ route('admin.index') }}">戻る</a>
    </body>
</html>