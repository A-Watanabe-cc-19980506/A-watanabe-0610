<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notifications_index.css') }}">
</head>
<body>
    <table class="notification_table">
        <tr>
            <th>お知らせid</th>
            <th>タイトル</th>
            <th>開始日</th>
            <th>終了日</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>

        @foreach ($notifications as $notification)
        <tr>
            <td>{{ $notification->id }}</td>
            <td>{{ $notification->title }}</td>
            <td>{{ $notification->start_at->format('Y/m/d') }}</td>
            <td>{{ $notification->end_at->format('Y/m/d') }}</td>
            <td><a href="{{ route('admin.notifications.show', $notification) }}">詳細</a></td>
            <td>
                <form action="{{ route('admin.notifications.destroy', $notification) }}"
                method="POST" onsubmit="return confirm('削除しますか?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="link-button">削除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <a href="{{ route('admin.index') }}">戻る</a>
</body>
</html>
