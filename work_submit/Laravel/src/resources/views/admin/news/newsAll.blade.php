<html>
<head>
    <meta charset="UTF-8">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
</head>
<body>
    <div>
        <table class="news_table">
            <thead>
                <tr>
                    <th>お知らせID</th>
                    <th>タイトル</th>
                    <th>開始日</th>
                    <th>終了日</th>
                    <th>詳細</th>
                    <th>削除</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($notifications as $notification)
                    <tr>
                        <td>{{ $notification->id }}</td>
                        <td>{{ $notification->title }}</td>
                        <td>{{ $notification->start_at->format('Y/m/d') }}</td>
                        <td>{{ $notification->end_at->format('Y/m/d') }}</td>
                        <td>
                            <a href="{{ route('admin.news.edit', $notification->id) }}" class="edit_btn">詳細</a>
                        <td>
                            <form class="delete_form" method="POST" action="{{ route('admin.news.destroy', $notification->id) }}">
                                <input type="hidden" name="id" value="{{ $notification->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete_button">削除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            <a class="back_button" href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>

</body>
</html>