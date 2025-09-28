<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お知らせ一覧</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  </head>
  <body>
    <h1>お知らせ一覧</h1>
  <div>
    @forelse($notices as $n)
    <div>
      <p class="news_line"><span class="news_date">{{ optional($n->start_at)->format('Y/m/d') }}</span><a class="news_title" href="{{ route('front.notices.show', $n) }}">{{ $n->title }}</a></p>
    </div>
      @empty
        <div class="empty">表示期間内のお知らせはありません。</div>
      @endforelse
    </div>
    @if(method_exists($notices,'links'))<div class="pagination_wrap">{{ $notices->links() }}</div>@endif
    <a href="{{ route('dashboard') }}">トップへ戻る</a>
  </body>
</html>
