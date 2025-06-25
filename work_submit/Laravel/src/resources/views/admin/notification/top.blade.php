<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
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
            <td>{{ Str::limit($notification->title , 20, '...')}}</td>
            <td>{{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}</td>
            <td>{{ \Carbon\Carbon::parse($notification->end_at)->format('Y/m/d') }}</td>
            <td><a href="{{route('admin.notification.detail', $notification->id)}}">詳細</a></td>
            <td>
                <form method="post" action="{{route('admin.notification.delete',$notification->id)}}">
                    @method('DELETE')
                    @csrf
                    <button class="delete_btn" type="submit" onclick="return confirm('削除しますか？')">削除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    <a href="{{route('admin.index')}}">戻る</a>
</body>

</html>