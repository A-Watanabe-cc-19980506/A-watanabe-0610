<html>

<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_common.css') }}">
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @php
        $notificationTitleLimit = 20; // お知らせタイトルの最大表示文字数
    @endphp

    <table class="notification_table">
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
            @foreach ($notifications as $notification)
                <tr>
                    <td>{{ $notification->id }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($notification->title, $notificationTitleLimit, '...') }}</td>
                    <td>{{ $notification->start_at->format('Y/m/d') }}</td>
                    <td>{{ $notification->end_at->format('Y/m/d') }}</td>
                    <td><a href="{{ route('admin.notifications.show', $notification->id) }}">詳細</a></td>
                    <td>
                        <form method="post" action="{{ route('admin.notifications.destroy', $notification->id) }}"
                            class="link_btn_form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link_btn" onclick="return confirm('削除しますか?')">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>

</body>

</html>
