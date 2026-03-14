<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin/notification_index.css') }}">
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>お知らせid</th>
                <th>タイトル</th>
                <th>開始日</th>
                <th>終了日</th>
                <th>詳細</th>
                <th>削除</th>
            </tr>
        </thead>
        <tbody>
        @foreach($notifications as $notification)
            <tr>
                <td>{{ $notification->id }}</td>
                <td class="notification_title">{{ $notification->title }}</td>
                <td>{{ $notification->start_at }}</td>
                <td>{{ $notification->end_at }}</td>
                <td><a href="{{ route('admin.notifications.edit',$notification->id) }}">詳細</a></td>
                <td>
                    <form action="{{ route('admin.notifications.destroy',$notification->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('削除しますか？')">削除</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="back_area">
        <a href="{{ route('admin.index') }}" class="back_link">戻る</a>
    </div>
</body>
</html>