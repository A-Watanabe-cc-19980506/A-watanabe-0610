<!DOCTYPE html>
<html lang="ja">

<head>
  <title>お知らせ一覧</title>
  <link rel="stylesheet" href="{{ asset('css/user_top.css') }}">
</head>

<body>
  <h1>お知らせ一覧</h1>
  <div>
    @foreach ($notices as $notice)
    <div>
      <p>{{ \Carbon\Carbon::parse($notice->start_at)->format('Y/m/d') }}
        <a class="white_space overflow_wrap" href="{{ route('notices.show', $notice->id) }}">{{ $notice->title }}</a>
      </p>
    </div>
    @endforeach
  </div>

  <a href="{{ route('index') }}">トップへ戻る</a>

</body>

</html>