<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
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
                @foreach ($notifications as $notification)
                <tr>
                    <td>{{ $notification->id }}</td>
                    <td class="notification_name_td">{{ $notification->title }}</td>
                    <td>{{ $notification->start_at }}</td>
                    <td>{{ $notification->end_at }}</td>
                    <td>
                        <a href="{{ route('admin.notifications.edit', $notification->id) }}" class="">詳細</a>
                    </td>
                    <td>
                        <a href="{{ route('admin.notifications.destroy', $notification) }}" onclick="event.preventDefault(); if(confirm('削除しますか?')) { document.getElementById('delete-form-{{ $notification->id }}').submit(); }">削除</a>
                        <form id="delete-form-{{ $notification->id }}" action="{{ route('admin.notifications.destroy', ['notification'=>$notification->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ url('/admin') }}">戻る</a>
    </body>
</html>