<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/css/admin_product.css" rel="stylesheet">
    <title>商品一覧</title>
</head>

<body>
    <table>
        <tr>
            <th>商品id</th>
            <th class="product_list">商品名</th>
            <th class="product_list">カテゴリ</th>
            <th class="product_list">価格</th>
            <th class="product_list">詳細</th>
            <th class="product_list">削除</th>
        </tr>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }} </td>
            <td class="product_list">{{ $product->name }}</td>
            <td class="product_list">{{ $product->category->name }}</td>
            <td class="product_list">{{ $product->price }}</td>
            <td class="product_list"> <a class="btn_product" href="{{ route('admin.product.detail', $product->id) }}">詳細</a></td>
            <td class="product_list">
                <form id="delete-form-{{ $product->id }}" action="{{ route('admin.product.destroy', $product) }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $product->id }}">
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $product->id }}').submit();">削除</a>
            </td>

        </tr>
        @endforeach
    </table>

    <a href="/admin">戻る</a>
</body>


</html>