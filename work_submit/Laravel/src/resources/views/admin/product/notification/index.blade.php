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
        @foreach($notifications as $notification)
        <tr>
            <td>{{ $notification->id }} </td>
            <td class="product_list">{{ $notification->title }}</td>
            <td class="product_list">{{ $notification->text }}</td>
            <td class="product_list">{{ $notification->start_at }}</td>
            <td class="product_list">{{ $notification->end_at }}</td>
            <td class="product_list"><a class="btn_product" href="{{ route('admin.product.detail') }}">詳細</a></td>

            <td class="product_list"><a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $notification->id }}').submit();">
                    削除
               @endforeach </a></td>
        </tr>
    </table><br>
    <a href="/admin">戻る</a>
</body>


</html>