<html>
    <head>
        <title>商品一覧</title>
        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    </head>
    <body>
        <table class="products_table">
            <tbody>
                <tr>
                    <th style="text-align: left; padding-right: 40px;">商品id</th>
                    <th style="text-align: left; padding-right: 40px;">商品名</th>
                    <th style="text-align: left; padding-right: 40px;">カテゴリ</th>
                    <th style="text-align: left; padding-right: 40px;">価格</th>
                    <th style="text-align: left; padding-right: 40px;">詳細</th>
                    <th style="text-align: left; padding-right: 40px;">削除</th>
                </tr>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>
                        {{ $product->category->category ?? '未設定' }}
                    </td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <a href="{{ route('admin.product.show', $product->id) }}">詳細</a>
                    </td>
                    <td>
                        <a href="{{ route('admin.product.delete', $product->id) }}">削除</a>
                 <form action="{{ route('admin.product.detail', $product->id) }}" method="POST" style="display:inline;">
                     @csrf
                     @method('DELETE')
                       <button type="submit" style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer; padding: 0;"
                       onclick="return confirm('削除しますか?')">削除</button>
                    </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="/admin">戻る</a>
    </body>
</html>
