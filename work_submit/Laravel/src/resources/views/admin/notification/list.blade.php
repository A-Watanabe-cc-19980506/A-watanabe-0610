<html>
    <head>
        <title>お知らせ一覧</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <table>
            <tr>
                <th><b>お知らせid</b></th>
                <th><b>タイトル</b></th>
                <th><b>開始日</b></th>
                <th><b>終了日</b></th>
                <th><b>詳細</b></th>
                <th><b>削除</b></th>
            </tr>            
            <tr>
                <td>
                    <a href="">詳細</a>
                </td>
                <td>
                    <a href="" onclick="return confirm('削除しますか?')">削除</a>
                </td>
            </tr>
        </table>
        <a href="{{ route('admin.index') }}">戻る</a>
    </body>
</html>