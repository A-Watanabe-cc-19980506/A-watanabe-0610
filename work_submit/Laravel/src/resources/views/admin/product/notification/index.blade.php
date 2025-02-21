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
            <th class="product_list">お知らせid</th>
            <th class="product_list">タイトル</th>
            <th class="product_list">開始日</th>
            <th class="product_list">終了日</th>
            <th class="product_list">詳細</th>
            <th class="product_list">削除</th>
        </tr>
        <tr>
            @foreach($notifications as $notification)

            <td class="product_list">{{ $notification->id }} </td>
            <td class="product_list">{{ $notification->title }}</td>
            <td class="product_list">{{ $notification->start_at }}</td>
            <td class="product_list">{{ $notification->end_at }}</td>
            <td class="product_list"><a class="btn_product" href="{{ route('admin.product.notification.detail', $notification->id) }}">詳細</a></td>
            
            <td class="product_list">
                <form id="delete-form-{{ $notification->id }}" action="{{ route('admin.notification.destroy', $notification->id) }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $notification->id }}">
                </form>

                <!-- 削除用のアンカータグ -->
                <a href="#" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $notification->id }}').submit();">削除</a>
            </td>
        </tr>


        @endforeach
    </table>

    <img src="/src/public/storage/images/books.jpg" alt="画像"></p>
    <a href="/admin">戻る</a>
</body>


</html>