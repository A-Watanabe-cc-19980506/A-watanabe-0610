<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product_index.css') }}">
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
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->category }}</td>
            <td>{{ $product->price }}</td>
            <td>
                <a href="{{ route('admin.products.show', $product) }}">詳細</a>
            </td>

            <td>
                <form action="{{ route('admin.products.destroy', $product->id) }}"
                      method="POST"
                      onsubmit="return confirm('削除しますか?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="link-button">削除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <a href="{{ route('admin.index') }}">戻る</a>
</body>
</html>