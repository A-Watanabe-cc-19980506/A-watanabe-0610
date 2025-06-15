<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('css/categories.css') }}">
    </head>
    <body>
        <table class="products_table">
            <tbody>
                <tr>
                    <th style="text-align: left; padding-right: 40px;">お知らせid</th>
                    <th style="text-align: left; padding-right: 40px;">タイトル</th>
                    <th style="text-align: left; padding-right: 40px;">開始日</th>
                    <th style="text-align: left; padding-right: 40px;">終了日</th>
                    <th style="text-align: left; padding-right: 40px;">詳細</th>
                    <th style="text-align: left; padding-right: 40px;">削除</th>
                </tr>
                @foreach($notifications as $notification)
                <tr>
                    <td>{{ $notification->id }}</td>
                    <td>{{ $notification->title }}</td>
                    <td>{{ $notification->start_date }}</td>
                    <td>{{ $notification->end_date }}</td>
                    <td>
                        <a href="{{ route('admin.notifications.show', $notification->id) }}">詳細</a>
                    </td>
                    <td>
                     <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer; padding: 0";
                     onclick="return confirm('削除しますか？')">削除</button>
                    </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if(auth()->check() && auth()->user()->is_admin)
    <a href="{{ route('admin.home.index') }}">トップへ戻る</a>
@else
    <a href="{{ route('home') }}">トップへ戻る</a>
@endif

    </body>
</html>