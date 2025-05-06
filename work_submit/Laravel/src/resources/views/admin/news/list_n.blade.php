<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/admin_news.css') }}">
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
                @foreach($data as $val)
                <tr>
                    <td>{{ $val->id }}</td>
                    <td>{{ $val->title }}</td>
                    <td>{{ $val->start_at }}</td>
                    <td>{{ $val->end_at }}</td>
                    <td><a href="{{ route('admin.news.detail', $val->id) }}">詳細</a>
                    </td>
                    <td>
                        <a href="{{ route('admin.news.softdelete', $val->id) }}">削除</a>
                    </td>
                </tr>
                    @endforeach
            </tbody>
        </table>
        <a href="{{ route('admin.index') }}">戻る</a>
    </body>
</html>