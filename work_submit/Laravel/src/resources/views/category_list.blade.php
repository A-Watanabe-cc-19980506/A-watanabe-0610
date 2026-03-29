<h1>カテゴリ一覧</h1>

<ul>
    @foreach($categories as $category)
    <li>
        <a href="{{ route('categories.products', $category->id) }}">
            {{ $category->name }}
        </a>
    </li>
    @endforeach
</ul>