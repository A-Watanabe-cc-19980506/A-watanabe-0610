<!DOCTYPE html>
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
            @foreach ($notices as $notice)
            <tr>
                <td class="ellipsis">{{ $notice->id }}</td>
                <td class="ellipsis">{{ $notice->title }}</td>
                <td>{{ $notice->start_at }}</td>
                <td>{{ $notice->end_at }}</td>
                <td>
                    <a href="{{ route('admin.notices.edit', $notice->id) }}">詳細</a>
                </td>
                <td>
                    <form action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="link_button" onclick="return confirm('削除しますか?')">削除</button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
</body>

</html>