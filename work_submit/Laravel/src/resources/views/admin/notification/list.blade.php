<html>

<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin/notification/admin_notification_list.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <table class="table">
        <tr>
            <th>お知らせid</th>
            <th>タイトル</th>
            <th>開始日</th>
            <th>終了日</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>
        <!-- 登録したお知らせの内容を一覧で表示 -->
        @foreach ($notifications as $notification)
        <tr>
            <td>{{ $notification['id']}}</td>
            <td>{{ Str::limit($notification['title'], 20, '…') }}</td>
            <td>{{ \Carbon\Carbon::parse($notification['start_at'])->format('Y/m/d') }}</td>
            <td>{{ \Carbon\Carbon::parse($notification['end_at'])->format('Y/m/d') }}</td>
            <td><a href="{{ route('admin.notification.detail', $notification['id']) }}">詳細</a></td>
            <td>
                <form action="{{ route('admin.notification.destroy', $notification['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-button">削除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    <a href="{{route('admin.index')}}">戻る</a>
</body>

</html>