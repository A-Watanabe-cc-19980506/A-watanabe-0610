<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <table class="product_table">
        <tr>
            <th class="th_id">商品id</th>
            <th>商品名</th>
            <th>カテゴリ</th>
            <th>価格</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>

        @foreach ($products as $product)
        <tr>
            <td class="td_id">{{ $product->id }}</td>
            <td class="td_ellipsis">{{ $product->name }}</td>
            <td>{{ $product->category->name ?? '' }}</td>
            <td>{{ $product->price }}</td>
            <td>
                <a href="{{ route('admin.product.edit', $product->id) }}">詳細</a>
            </td>
            <td>
                <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" onsubmit="return confirm('削除しますか?')">
                    @csrf
                    <button type="submit" class="delete-link">削除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <a href="{{ route('admin.index') }}">戻る</a>

</body>

</html>