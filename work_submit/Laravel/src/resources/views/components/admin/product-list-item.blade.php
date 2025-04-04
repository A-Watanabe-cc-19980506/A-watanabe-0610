<div>
    <tr>
        <td>{{ $id }}</td>
        <td>{{ Str::limit($name, 39, '...') }}</td>
        <td>{{ $category }}</td>
        <td>{{ $price }}</td>
        <td><a href="/admin/product/detail/{{ $id }}">詳細</a></td>
        <td><a href="/admin/product/delete/{{ $id }}" onclick="return confirm('削除しますか?')">削除</a></td>
    <tr>
</div>
