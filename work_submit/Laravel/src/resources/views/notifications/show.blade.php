<h1>{{ $notification->title }}</h1>

@if(!empty($notification->text))
    <div class="notice_content">
        {!! nl2br(e($notification->text)) !!}
    </div>
@endif

<a href="{{ route('notifications.list') }}">お知らせ一覧へ戻る</a>