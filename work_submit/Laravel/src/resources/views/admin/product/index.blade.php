
<html>
    <head>
        <title>商品一覧</title>
        <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    </head>
    <body>
        <div id="container">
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
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->category }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit',$product->id) }}">詳細</a>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}"
                            onsubmit="return confirm('削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-link">削除</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
         <br>
        <a href="{{ route('admin.index') }}">管理トップへ戻る</a>
    </body>
</html>
