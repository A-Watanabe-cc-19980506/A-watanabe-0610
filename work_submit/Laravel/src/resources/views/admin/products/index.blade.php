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
                @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td class="product_name_td">{{ $product->name }}</td>
                    <td>
                        {{ $product->category ?? '未選択' }}
                    </td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="">詳細</a>
                    </td>
                    <td>
                        <a href="{{ route('admin.products.destroy', $product) }}" onclick="event.preventDefault(); if(confirm('削除しますか?')) { document.getElementById('delete-form-{{ $product->id }}').submit(); }">削除</a>
                        <form id="delete-form-{{ $product->id }}" action="{{ route('admin.products.destroy', ['product'=>$product->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ url('/admin') }}">戻る</a>
    </body>
</html>