<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{asset('/css/admin_list.css')}}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <table>
            <tr>
                <th class="table-title">お知らせid</th>
                <th class="table-title">タイトル</th>
                <th class="table-title">開始日</th>
                <th class="table-title">終了日</th>
                <th class="table-title">詳細</th>
                <th class="table-title">削除</th>
            </tr>
            @foreach($notice as $notice)
            <tr>
                <td>{{ $notice ->id }}</td>
                <td>{{ Str::limit($notice->title, 20, '...') }}</td>
                <td>{{ $notice ->start->format('Y-m-d')}}</td>
                <td>{{ $notice ->end->format('Y-m-d') }}</td>
                <td><a href="{{ route('admin.notice.detail', $notice['id']) }}">詳細</a></td>
                <td>
                    <form method="post" action="{{route('admin.notice.destroy',$notice['id'])}}">
                        @csrf
                        <button class="delete-btn" type="submit">削除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
        <a href="{{route('admin.index')}}">戻る</a>
    </body>
</html>