<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お知らせ一覧</title>
    </head>
    <body>

        <h1>お知らせ一覧</h1>

        <div>
            @foreach($notices as $notice)
                <div>
                    <p>
                        {{ \Carbon\Carbon::parse($notice->start_date)->format('Y/m/d') }}
                        &nbsp;&nbsp;
                        <a href="/notification/detail/{{ $notice->id }}">
                            {{ $notice->title }}
                        </a>
                    </p>
                </div>
            @endforeach
        </div>

        <a href="{{ route('user.index') }}">トップへ戻る</a>

    </body>
</html>