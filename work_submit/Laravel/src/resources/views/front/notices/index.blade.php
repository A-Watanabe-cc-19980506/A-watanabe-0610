<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お知らせ一覧</title>
  </head>
  <body>
    <h1>お知らせ一覧</h1>
    <div>
      @forelse($notices as $n)
        <div>
          <p>{{ optional($n->start_at)->format('Y/m/d') }}&nbsp;&nbsp;<a href="{{ route('front.notices.show', $n) }}">{{ $n->title }}</a></p>
        </div>
      @empty
      @endforelse
    </div>
    <a href="{{ route('dashboard') }}">トップへ戻る</a>
  </body>
</html>
