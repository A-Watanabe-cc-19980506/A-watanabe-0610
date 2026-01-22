<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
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

        @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td class="product_name_cell">{{ $product->name }}</td>
                <td>{{ $product->category->category ?? '未設定' }}</td>
                <td>{{ number_format($product->price) }}</td>
                <td>
                    <a href="{{ route('admin.products.show', $product->id) }}">詳細</a>
                </td>
                <td>
                    <a href="{{ route('admin.products.destroy', $product->id) }}"
                       onclick="event.preventDefault(); if(confirm('削除しますか?')) document.getElementById('delete-form-{{ $product->id }}').submit();">
                        削除
                    </a>
                    <form id="delete-form-{{ $product->id }}"
                          action="{{ route('admin.products.destroy', $product->id) }}"
                          method="POST" style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <a href="{{ route('admin.dashboard') }}">戻る</a>

</body>
</html>

