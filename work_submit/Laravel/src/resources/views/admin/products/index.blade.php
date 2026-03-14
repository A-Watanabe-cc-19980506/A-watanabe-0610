<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin/product_index.css') }}">
</head>
<body>
    <table>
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
        @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td class="product_name">{{ $product->name }}</td>
                <td>{{ $product->category->category }}</td>
                <td>{{ $product->price }}</td>
                <td><a href="{{ route('admin.products.edit',$product->id) }}">詳細</a></td>
                <td>
                    <form action="{{ route('admin.products.destroy',$product->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('削除しますか？')">削除</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="back_area">
        <a href="{{ route('admin.index') }}" class="back_link">戻る</a>
    </div>
</body>
</html>