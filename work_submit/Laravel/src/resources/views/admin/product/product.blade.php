<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table>
        <tr>
            <th>商品id</th>
            <th>商品名</th>
            <th>カテゴリ</th>
            <th>価格</th>
        </tr>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }} </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name }}</td>
            <td>{{ $product->price }}</td>
        </tr>
<form action="{{ route('admin.product.destroy', $product) }}" data-method="DELETE">
<input type="hidden" name="id" value="{{ $product->id }}">
       <button type="submit">aa</button>
    </table>
</body></form>

</html>@endforeach