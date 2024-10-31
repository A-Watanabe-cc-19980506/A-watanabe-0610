<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
        <title>お知らせ一覧</title>
    </head>
    <body>
        <table class="notification_table">
            <tr>
                <th class="notification_table_th">お知らせid</th>
                <th class="notification_table_th">タイトル</th>
                <th class="notification_table_th">開始日</th>
                <th class="notification_table_th">終了日</th>
                <th class="notification_table_th">詳細</th>
                <th class="notification_table_th">削除</th> 
            </tr>
            @foreach($notification_list as $notification)
                <tr>
                    <td>{{ $notification->id }}</td>
                    <td>{{ Str::limit($notification->title,19) }}</td>
                    <td>{{ $notification->start_at->format('Y/m/d') }}</td>
                    <td>{{ $notification->end_at->format('Y/m/d') }}</td>
                    <td>
                        <a href="{{ route('admin.notification.detail',['id'=>$notification->id]) }}">詳細</a>
                    </td>
                    <td>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('delete_form_{{ $notification->id }}').submit();">
                            削除
                        </a>
                        <form id="delete_form_{{ $notification->id }}" action="{{ route('admin.notification.delete',['id'=>$notification->id] )}}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        <a href="{{ route('admin.top')}}">戻る</a>
    </body>
</html>