<html>

<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <table class="notification_table">
        <tbody>
            <tr>
                <th>お知らせid</th>
                <th>タイトル</th>
                <th>開始日</th>
                <th>終了日</th>
                <th>詳細</th>
                <th>削除</th>
            </tr>
            @foreach($notifications as $notification)
                <tr>
                    <td>{{ $notification->id }}</td>
                    <td>
                        <p class="compact">{{ $notification->title }}</p>
                    </td>
                    <td>{{ $notification->start_at->format('Y/m/d') }}</td>
                    <td>{{ $notification->end_at->format('Y/m/d') }}</td>
                    <td><a href="{{ route('admin.notification.show', $notification->id) }}">詳細</a></td>
                    <td>
                        <form class="delete-form" action="{{ route('admin.notification.destroy', $notification->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="delete-link" type="submit"
                                onclick="if(confirm('削除しますか？')){ alert('削除しました'); } else { alert('キャンセルしました'); }">
                                削除
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.index')}}">戻る</a>

</body>

</html>