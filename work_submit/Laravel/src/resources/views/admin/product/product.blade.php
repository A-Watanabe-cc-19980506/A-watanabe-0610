<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <title>Document</title>
</head>

<body>
    <table>
        <tr>
            <th class="product_list">商品id</th>
            <th class="product_list">商品名</th>
            <th class="product_list">カテゴリ</th>
            <th class="product_list">価格</th>
            <th class="product_list">詳細</th>
            <th class="product_list">削除</th>
        </tr>
        @foreach($products as $product)
        <tr>
            <td class="product_list">{{ $product->id }} </td>
            <td class="product_list">{{ $product->name }}</td>
            <td class="product_list">{{ $product->category->name }}</td>
            <td class="product_list">{{ $product->price }}</td>
            <td class="product_list"><a href="/detail">詳細</a></td>
            <td class="product_list"><a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $product->id }}').submit();">
                    削除
                </a></td>
        </tr>
    </table>
</body>


</html>@endforeach