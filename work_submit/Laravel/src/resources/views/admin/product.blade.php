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
        @foreach($products as $row => $value)
        <tr>
            <td>{{$value['id']}}</td>
            <td>{{Str::limit($value['name'], 40, '…')}}</td>
            <td>{{$value['category']}}</td>
            <td>{{$value['price']}}</td>
            <td><a href="{{ route ('admin.product.detail',['id'=> $value['id'] ] ) }}">詳細</a></td>
            <td>
                <a href="{{ route ('admin.product.destroy',['id'=> $value['id'] ] ) }}" onclick="return confirm('削除しますか?')">削除</a>
            </td>
        </tr>
        @endforeach
    </table>

    <div>
        <a href="{{ route('admin.index') }}">戻る</a>
    </div>
</body>

</html>