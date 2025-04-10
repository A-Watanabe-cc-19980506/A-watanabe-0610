<html>
    <head>
        <title>商品一覧</title>
        <link rel="stylesheet" href="{{asset('/css/admin_list.css')}}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <table>
            <tr>
                <th class="table-title">商品id</th>
                <th class="table-title">商品名</th>
                <th class="table-title">カテゴリ</th>
                <th class="table-title">価格</th>
                <th class="table-title">詳細</th>
                <th class="table-title">削除</th>
            </tr>
            @foreach($product as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ Str::limit($product->name,20,'...') }}</td>
                <td>{{ $product->category ?? '未設定' }}</td>
                <td>{{ $product->price }}</td>
                <td><a href="{{ route('admin.product.detail',$product['id']) }}">詳細</a></td>
                <td>
                    <form method="post" action="{{route('admin.product.destroy',$product['id'])}}">
                        @csrf
                        <button class="delete-btn" type="submit" onclick="return confirm('削除しますか？');">削除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
        <a href="{{route('admin.index')}}">戻る</a>
    </body>
</html>