<h1>お知らせ一覧</h1>

<a href="{{ route('admin.news.create') }}">新規作成</a>

@foreach($news as $n)
<div style="border:1px solid #ccc; margin:10px; padding:10px;">
    <p>タイトル：{{ $n->title }}</p>
    <p>内容：{{ $n->content }}</p>

    <a href="{{ route('admin.news.edit', $n->id) }}">編集</a>

    <form action="{{ route('admin.news.destroy', $n->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">削除</button>
    </form>
</div>
@endforeach