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
                    <td>{{ Str::limit($val->title, 7) }}</td>
                    <td>{{ $val->start_at }}</td>
                    <td>{{ $val->end_at }}</td>
                    <td><a href="{{ route('admin.news.detail', $val->id) }}">詳細</a>
                    </td>
                    <td>
                        <form action="{{ route('admin.news.softdelete') }}" method="POST">
                        <input type="hidden" name="n_id" value="{{ $val->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn">削除</button>
                        </form>
                    </td>
                </tr>
                    @endforeach
            </tbody>
        </table>
        <a href="{{ route('admin.index') }}">戻る</a>
    </body>
</html>