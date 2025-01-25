<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/notification.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <table class="notification_table">
            <tr>
                <th><b>お知らせid</b></th>
                <th><b>タイトル</b></th>
                <th><b>開始日</b></th>
                <th><b>終了日</b></th>
                <th><b>詳細</b></th>
                <th><b>削除</b></th>
            </tr>  
            @foreach($notifications as $notification)          
            <tr>
                <td>{{ $notification['id'] }}</td>
                <td>{{ $notification['title'] }}</td>
                <td>{{ $notification['start_at']->format('Y/m/d') }}</td>
                <td>{{ $notification['end_at']->format('Y/m/d') }}</td>
                <td>
                    <a href="{{ route('admin.notification.detail', $notification['id']) }}">詳細</a>
                </td>
                <td>
                    <a href="{{ route('admin.notification.delete', $notification['id']) }}">削除</a>
                </td>
            </tr>
            @endforeach
        </table>
        <a href="{{ route('admin.index') }}">戻る</a>
    </body>
</html>