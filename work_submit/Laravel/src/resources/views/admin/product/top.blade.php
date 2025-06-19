<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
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
            @if($products)
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ Str::limit($product->name, 40, '...') }}</td>
                <td>@if($product->category_id == 1)
                    ファッション
                    @elseif($product->category_id == 2)
                    ホビー
                    @elseif($product->category_id == 3)
                    書籍
                    @endif
                </td>
                <td>{{ $product->price }}</td>
                <td><a href="{{route('admin.product.detail', $product->id)}}">詳細</a></td>
                <td>
                    <form method="post" action="{{route('admin.product.delete',$product->id)}}">
                        @method('DELETE')
                        @csrf
                        <button class="delete_btn" type="submit" onclick="return confirm('削除しますか？')">削除</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>
    <a href=" {{ route('admin.index') }}">戻る</a>
</body>

</html>